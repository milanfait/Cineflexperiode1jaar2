<div class="center-page">
    <div class="betalen-container">
        <h1>Kies een betaalmethode</h1>
        <div class="payment-options">
            <div class="payment-option" data-method="PayPal">
                <img src="../img/paypal.png" alt="PayPal">
            </div>
            <div class="payment-option" data-method="Creditcard">
                <img src="../img/creditcard.png" alt="Creditcard">
            </div>
            <div class="payment-option" data-method="iDEAL">
                <img src="../img/ideal.png" alt="iDEAL">
            </div>
            <div class="payment-option" data-method="Apple Pay">
                <img src="../img/applepay.png" alt="Apple Pay">
            </div>
            <div class="payment-option" data-method="Cash">
                <img src="../img/cash.png" alt="Cash">
            </div>
        </div>

        <form method="post" action="php/betalen.php">
            <div class="confirm-section" id="confirm-section">
                <p id="selected-method-text"></p>
                <button type="submit" name="bevestig_betaling" class="betalen-button" disabled>
                    Bevestig betaling
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const options = document.querySelectorAll('.payment-option');
    const confirmSection = document.getElementById('confirm-section');
    const selectedText = document.getElementById('selected-method-text');
    const confirmBtn = confirmSection.querySelector('.betalen-button');

    options.forEach(option => {
        option.addEventListener('click', () => {
            options.forEach(o => o.classList.remove('selected'));
            option.classList.add('selected');
            confirmSection.style.display = 'flex';
            selectedText.innerHTML = "Gekozen methode: <strong>" + option.dataset.method + "</strong>";
            confirmBtn.disabled = false; // enable button
        });
    });
</script>
