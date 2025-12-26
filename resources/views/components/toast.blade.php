<div
    id="appToast"
    class="toast align-items-center border-0 position-fixed bottom-0 end-0 m-4"
    role="alert"
    aria-live="assertive"
    aria-atomic="true"
    style="z-index: 1055;"
>
    <div class="d-flex">
        <div class="toast-body text-white" id="toastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto"></button>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('toast', ({ type, message }) => {
            const toastEl = document.getElementById('appToast')
            const body = document.getElementById('toastMessage')

            toastEl.className = `toast align-items-center text-bg-${type} border-0 position-fixed top-0 end-0 m-4 show`
            body.innerText = message

            const toast = bootstrap.Toast.getOrCreateInstance(toastEl)
            toast.show()

            setTimeout(() => toast.hide(), 3000)
        })
    })
</script>
