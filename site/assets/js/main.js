document.addEventListener('DOMContentLoaded', () => {
    const burgerBtn = document.getElementById('burgerBtn');
    const mainNav = document.getElementById('mainNav');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    if (burgerBtn && mainNav) {
        burgerBtn.addEventListener('click', () => {
            mainNav.classList.toggle('open');
        });
    }

    const showMessage = (element, text, type = 'error') => {
        if (!element) return;
        element.textContent = text;
        element.classList.remove('hidden', 'alert-success', 'alert-error');
        element.classList.add('alert', type === 'success' ? 'alert-success' : 'alert-error');
    };

    const hideMessage = (element) => {
        if (!element) return;
        element.textContent = '';
        element.classList.add('hidden');
        element.classList.remove('alert-success', 'alert-error');
    };

    const commentForm = document.getElementById('commentForm');
    if (commentForm) {
        commentForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            const messageBox = document.getElementById('commentMessage');
            hideMessage(messageBox);

            try {
                const formData = new FormData(commentForm);
                const response = await fetch(commentForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (!data.success) {
                    showMessage(messageBox, data.message || 'Не удалось добавить комментарий');
                    return;
                }

                const commentsList = document.getElementById('commentsList');
                const emptyComments = document.getElementById('emptyComments');
                if (emptyComments) {
                    emptyComments.remove();
                }

                const comment = document.createElement('div');
                comment.className = 'comment';
                comment.dataset.commentId = String(data.comment.id);
                comment.innerHTML = `
                    <div class="comment-meta">${data.comment.user_name} · ${data.comment.created_at}</div>
                    <div class="comment-text">${data.comment.content_html}</div>
                    <button
                        type="button"
                        class="like-btn mt-1"
                        data-type="comment"
                        data-id="${data.comment.id}"
                    >❤ <span class="like-count">${data.comment.likes_count}</span></button>
                `;
                commentsList.prepend(comment);

                const countNode = document.getElementById('commentsCount');
                if (countNode) {
                    countNode.textContent = String(Number(countNode.textContent || '0') + 1);
                }

                commentForm.reset();
                showMessage(messageBox, data.message || 'Комментарий добавлен', 'success');
            } catch (error) {
                showMessage(messageBox, 'Ошибка сети. Попробуй ещё раз.');
            }
        });
    }

    document.body.addEventListener('click', async (event) => {
        const likeButton = event.target.closest('.like-btn');
        if (!likeButton) return;

        const type = likeButton.dataset.type;
        const id = likeButton.dataset.id;
        if (!type || !id) return;

        try {
            likeButton.disabled = true;
            const response = await fetch(likeButton.dataset.url || 'like.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-CSRF-Token': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({ type, id }).toString()
            });
            const data = await response.json();
            if (!data.success) {
                alert(data.message || 'Не удалось поставить лайк');
                return;
            }

            likeButton.classList.toggle('liked', Boolean(data.liked));
            const count = likeButton.querySelector('.like-count');
            if (count) {
                count.textContent = String(data.likes);
            }
        } catch (error) {
            alert('Ошибка сети при отправке лайка');
        } finally {
            likeButton.disabled = false;
        }
    });
});
