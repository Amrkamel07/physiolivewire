let deferredInstallPrompt = null

const isStandalone = () => {
    return window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone
}

const showInstallButton = () => {
    const button = document.getElementById('install-app-button')

    if (button && !isStandalone()) {
        button.classList.remove('hidden')
    }
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault()
    deferredInstallPrompt = event
    showInstallButton()
})

window.addEventListener('appinstalled', () => {
    deferredInstallPrompt = null
    document.getElementById('install-app-button')?.classList.add('hidden')
})

window.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('install-app-button')
    const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent)

    if (isIos && !isStandalone()) {
        showInstallButton()
    }

    button?.addEventListener('click', async () => {
        if (deferredInstallPrompt) {
            deferredInstallPrompt.prompt()
            await deferredInstallPrompt.userChoice
            deferredInstallPrompt = null
            button.classList.add('hidden')
            return
        }

        window.dispatchEvent(new CustomEvent('show-toast', {
            detail: {
                type: 'info',
                message: 'من iPhone اضغط مشاركة ثم Add to Home Screen لتثبيت التطبيق.',
            },
        }))
    })
})
