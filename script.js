document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('calculatorForm');
    const resultDiv = document.getElementById('result');
    const resetButton = document.querySelector('.btn-reset');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);
        const data = new URLSearchParams(formData).toString();

        try {
            const response = await fetch('kalkulator.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: data,
            });

            if (!response.ok) {
                throw new Error('Terjadi kesalahan pada server');
            }

            const text = await response.text();
            resultDiv.innerHTML = `<div class="result">${text}</div>`;
        } catch (error) {
            resultDiv.innerHTML = `<div class="result">Error: ${error.message}</div>`;
        }
    });

    resetButton.addEventListener('click', () => {
        form.reset();
        resultDiv.innerHTML = '';
    });
});