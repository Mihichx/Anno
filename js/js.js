document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.ship-selector').forEach(input => {
        input.addEventListener('change', function() {
            const shipId = this.getAttribute('data-ship-id');

            fetch(`db.php?id=${shipId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('ship-name').innerText = data.name;
                    document.getElementById('ship-description').innerText = data.description;
                    document.getElementById('ship-build_time').innerText = data.build_time;
                })
                .catch(error => console.error('Ошибка:', error));
        });
    });
});
