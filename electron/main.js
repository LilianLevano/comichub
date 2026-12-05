import { app, BrowserWindow, Menu, dialog, shell } from 'electron';
import { spawn } from 'node:child_process';
import { copyFileSync, existsSync } from 'node:fs';
import { createServer } from 'node:net';
import { homedir } from 'node:os';
import path from 'node:path';

const projectRoot = path.resolve(import.meta.dirname, '..');
const herdPhp = path.join(homedir(), '.config', 'herd', 'bin', 'php84', 'php.exe');
const laravelRouter = path.join(
    projectRoot, 'vendor', 'laravel', 'framework', 'src', 'Illuminate', 'Foundation', 'resources', 'server.php',
);
const serverStartTimeoutMs = 20_000;

let mainWindow = null;
let phpServer = null;
let isQuitting = false;

function abort(message) {
    dialog.showErrorBox('ComicHub', message);
    app.quit();
}

function findFreePort() {
    return new Promise((resolve, reject) => {
        const probe = createServer();

        probe.once('error', reject);
        probe.listen(0, '127.0.0.1', () => {
            const { port } = probe.address();

            probe.close(() => resolve(port));
        });
    });
}

/**
 * The app works on its own copy, so the project's database.sqlite is never modified.
 * No migrations run here: the copy already has the full schema, and the renamed
 * categories migration would make `migrate` try to create that table a second time.
 */
function prepareDatabase() {
    const database = path.join(app.getPath('userData'), 'comichub.sqlite');

    if (!existsSync(database)) {
        copyFileSync(path.join(projectRoot, 'database', 'database.sqlite'), database);
    }

    return database;
}

/**
 * Runs `php -S` directly rather than `artisan serve`: artisan strips these variables
 * from its child process, and killing it on Windows would orphan the real server.
 * Laravel's router reads the public directory from the working directory.
 */
function startPhpServer(port, appUrl, database) {
    const php = process.env.COMICHUB_PHP ?? (existsSync(herdPhp) ? herdPhp : 'php');

    phpServer = spawn(php, ['-S', `127.0.0.1:${port}`, laravelRouter], {
        cwd: path.join(projectRoot, 'public'),
        stdio: 'inherit',
        env: {
            ...process.env,
            APP_NAME: 'ComicHub',
            APP_URL: appUrl,
            DB_CONNECTION: 'sqlite',
            DB_DATABASE: database,
            MAIL_MAILER: 'log',
            QUEUE_CONNECTION: 'sync',
        },
    });

    phpServer.once('error', (error) => abort(`Impossible de lancer PHP (${php}) : ${error.message}`));
    phpServer.once('exit', (code) => {
        if (!isQuitting) {
            abort(`Le serveur PHP s'est arrêté (code ${code}).`);
        }
    });
}

async function waitForServer(appUrl) {
    const deadline = Date.now() + serverStartTimeoutMs;

    while (Date.now() < deadline) {
        try {
            const response = await fetch(`${appUrl}/up`);

            if (response.ok) {
                return;
            }
        } catch {
            // Not listening yet.
        }

        await new Promise((resolve) => setTimeout(resolve, 150));
    }

    throw new Error(`Le serveur PHP n'a pas répondu sur ${appUrl}.`);
}

function goBack() {
    const history = mainWindow?.webContents.navigationHistory;

    if (history?.canGoBack()) {
        history.goBack();
    }
}

function goForward() {
    const history = mainWindow?.webContents.navigationHistory;

    if (history?.canGoForward()) {
        history.goForward();
    }
}

function openExternally(url) {
    if (['http:', 'https:', 'mailto:'].includes(new URL(url).protocol)) {
        shell.openExternal(url);
    }
}

function buildMenu(appUrl) {
    return Menu.buildFromTemplate([
        {
            label: 'Navigation',
            submenu: [
                { label: 'Accueil', accelerator: 'Alt+Home', click: () => mainWindow?.loadURL(appUrl) },
                { label: 'Précédent', accelerator: 'Alt+Left', click: goBack },
                { label: 'Suivant', accelerator: 'Alt+Right', click: goForward },
                { type: 'separator' },
                { label: 'Recharger', role: 'reload' },
                { label: 'Quitter', role: 'quit' },
            ],
        },
        {
            label: 'Affichage',
            submenu: [
                { label: 'Zoom avant', role: 'zoomIn' },
                { label: 'Zoom arrière', role: 'zoomOut' },
                { label: 'Taille réelle', role: 'resetZoom' },
                { type: 'separator' },
                { label: 'Plein écran', role: 'togglefullscreen' },
                { label: 'Outils de développement', role: 'toggleDevTools' },
            ],
        },
    ]);
}

function createWindow(appUrl) {
    const appOrigin = new URL(appUrl).origin;

    mainWindow = new BrowserWindow({
        width: 1280,
        height: 860,
        minWidth: 800,
        minHeight: 600,
        title: 'ComicHub',
        icon: path.join(projectRoot, 'storage', 'app', 'public', 'logo.png'),
        autoHideMenuBar: true,
    });

    mainWindow.webContents.setWindowOpenHandler(({ url }) => {
        if (new URL(url).origin === appOrigin) {
            mainWindow.loadURL(url);
        } else {
            openExternally(url);
        }

        return { action: 'deny' };
    });

    mainWindow.webContents.on('will-navigate', (event, url) => {
        if (new URL(url).origin !== appOrigin) {
            event.preventDefault();
            openExternally(url);
        }
    });

    mainWindow.on('app-command', (_event, command) => {
        if (command === 'browser-backward') {
            goBack();
        } else if (command === 'browser-forward') {
            goForward();
        }
    });

    mainWindow.on('closed', () => {
        mainWindow = null;
    });

    mainWindow.loadURL(appUrl);
}

app.whenReady().then(async () => {
    try {
        const port = await findFreePort();
        const appUrl = `http://127.0.0.1:${port}`;

        startPhpServer(port, appUrl, prepareDatabase());
        await waitForServer(appUrl);

        Menu.setApplicationMenu(buildMenu(appUrl));
        createWindow(appUrl);
    } catch (error) {
        abort(error.message);
    }
});

app.on('before-quit', () => {
    isQuitting = true;
});

app.on('will-quit', () => {
    phpServer?.kill();
});

app.on('window-all-closed', () => {
    app.quit();
});
