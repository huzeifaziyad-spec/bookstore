document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    const statusDiv = document.getElementById('form-status');
    const submitBtn = contactForm.querySelector('.submit-btn');
    const btnText = submitBtn.querySelector('.btn-text');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            // UI Feedback: Loading
            submitBtn.disabled = true;
            btnText.textContent = 'Sending...';
            statusDiv.style.display = 'none';

            const formData = new FormData(contactForm);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('api/send_message.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    statusDiv.textContent = result.message || 'Message sent successfully!';
                    statusDiv.className = 'success';
                    statusDiv.style.display = 'block';
                    contactForm.reset();
                } else {
                    throw new Error(result.error || 'Failed to send message');
                }
            } catch (error) {
                statusDiv.textContent = error.message;
                statusDiv.className = 'error';
                statusDiv.style.display = 'block';
            } finally {
                submitBtn.disabled = false;
                btnText.textContent = 'Send Message';
            }
        });
    }
});
