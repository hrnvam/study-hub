export function initAjaxComments() {
    const form = document.querySelector('form[data-ajax-comment]');
    if (!form) return;

    const textarea = form.querySelector('textarea[name="content"]');
    const errorText = form.querySelector('[data-error-for="content"]');
    const button = form.querySelector('button[type="submit"]');
    const list = document.getElementById('comment-list');
    const count = document.getElementById('comment-count');
    const status = document.getElementById('comment-status');
    const empty = document.getElementById('no-comments');

    function showError(message) {
        errorText.textContent = message;
        textarea.setAttribute('aria-invalid', 'true');
        textarea.focus();
    }

    function clearError() {
        errorText.textContent = '';
        textarea.removeAttribute('aria-invalid');
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearError();
        button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 422) {
                const data = await response.json();
                showError(data.errors?.content?.[0] ?? 'Please check your comment.');
                return;
            }

            if (!response.ok) {
                showError('Something went wrong. Please try again.');
                return;
            }

            const data = await response.json();
            list.insertAdjacentHTML('afterbegin', data.html);
            count.textContent = data.count;
            empty.classList.add('hidden');
            form.reset();
            status.textContent = 'Your comment was posted.';
        } catch {
            showError('Network error. Please try again.');
        } finally {
            button.disabled = false;
        }
    });
}
