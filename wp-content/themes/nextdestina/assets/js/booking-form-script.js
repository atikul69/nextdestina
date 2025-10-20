document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('booking-form');

    if (!form) return;

    const step1 = document.getElementById('step-1');
    const step2 = document.getElementById('step-2');
    const step3 = document.getElementById('step-3');

    const step1Summary = document.getElementById('step1-summary');
    const step2Summary = document.getElementById('step2-summary');
    const travelerSummaryContent = document.getElementById('traveler-summary-content');

    // Next from Step 1
    document.getElementById('next-step').addEventListener('click', function () {
        const inputs = step1.querySelectorAll('input, textarea');
        let valid = true;

        inputs.forEach(input => {
            if (!input.checkValidity()) {
                input.reportValidity();
                valid = false;
            }
        });

        if (valid) {
            // Fill summary
            document.getElementById('summary-name').textContent = document.querySelector('input[name="first_name"]').value + ' ' + document.querySelector('input[name="last_name"]').value;
            document.getElementById('summary-email').textContent = document.querySelector('input[name="email"]').value;
            document.getElementById('summary-phone').textContent = document.querySelector('input[name="phone"]').value;

            step1.style.display = 'none';
            step2.style.display = 'block';
            step1Summary.style.display = 'block';
        }
    });

    // Edit Step 1
    document.getElementById('edit-step-1').addEventListener('click', function () {
        step1.style.display = 'block';
        step2.style.display = 'none';
        step3.style.display = 'none';

        step1Summary.style.display = 'none';
        step2Summary.style.display = 'none';
    });

    // Next from Step 2
    document.getElementById('next-step-2').addEventListener('click', function () {
        const inputs = step2.querySelectorAll('input');
        let valid = true;

        inputs.forEach(input => {
            if (!input.checkValidity()) {
                input.reportValidity();
                valid = false;
            }
        });

        if (valid) {

            step2.style.display = 'none';
            step3.style.display = 'block';
            step2Summary.style.display = 'block';
        }
    });

    // Edit Step 2
    document.getElementById('edit-step-2').addEventListener('click', function () {
        step2.style.display = 'block';
        step3.style.display = 'none';
        step2Summary.style.display = 'none';
    });

});
