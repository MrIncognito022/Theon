document.addEventListener('DOMContentLoaded', function () {
    const categoryDropdown = document.getElementById('category-filter');
    const postsResult = document.getElementById('posts-result');

    if (!categoryDropdown || !postsResult) {
        return;
    }

    categoryDropdown.addEventListener('change', function () {
        const categoryId = this.value;

        if (!categoryId) {
            postsResult.innerHTML = '<p>Please select a category.</p>';
            return;
        }

        postsResult.innerHTML = '<p>Loading posts...</p>';

        const formData = new FormData();
        formData.append('action', 'theon_filter_posts');
        formData.append('category_id', categoryId);

        fetch(theon_ajax.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(function (response) {
            return response.text();
        })
        .then(function (data) {
            postsResult.innerHTML = data;
        })
        .catch(function () {
            postsResult.innerHTML = '<p>Something went wrong.</p>';
        });
    });
});