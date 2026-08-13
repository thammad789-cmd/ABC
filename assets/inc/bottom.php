 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/lib/easing/easing.min.js"></script>
    <script src="./assets/lib/waypoints/waypoints.min.js"></script>
    <script src="./assets/lib/lightbox/js/lightbox.min.js"></script>
    <script src="./assets/lib/owlcarousel/owl.carousel.min.js"></script>
<script>
     const passwordField = document.getElementById("password");
        const toggleIcon = document.getElementById("toggleIcon");

        // Hide icon until user types something
        toggleIcon.style.display = "none";

        passwordField.addEventListener("input", () => {
            toggleIcon.style.display = passwordField.value ? "block" : "none";
        });

        function togglePassword() {
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            }
        }
</script>
<script>
      $(document).ready(function() {
    $(".msg").fadeOut(5000);
});
</script>
<script>
function incrementQty(btn) {
    let display = btn.parentElement.querySelector('.qty-display');
    let hiddenInput = btn.closest('form').querySelector('.hidden-qty');
    let qty = parseInt(display.textContent);
    qty++;
    display.textContent = qty;
    hiddenInput.value = qty;
}

function decrementQty(btn) {
    let display = btn.parentElement.querySelector('.qty-display');
    let hiddenInput = btn.closest('form').querySelector('.hidden-qty');
    let qty = parseInt(display.textContent);
    if(qty > 1) qty--;
    display.textContent = qty;
    hiddenInput.value = qty;
}
</script>
<script>
function hideAllBoxes() {
    document.getElementById('bankBox').style.display = 'none';
    document.getElementById('payment_image').required = false;
}

function showPaymentBox(id) {
    hideAllBoxes();
    if (id === 'bankBox') {
        document.getElementById(id).style.display = 'block';
        // require screenshot for non-COD methods
        document.getElementById('payment_image').required = true;
    }
}

document.querySelectorAll('input[name="payment_method"]').forEach(function(el){
    el.addEventListener('change', function(){
        if (this.value === 'cod') {
            hideAllBoxes();
        } else if (this.value === 'bank') {
            showPaymentBox('bankBox');
        }
    });
});
</script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Template Javascript -->
    <script src="./assets/js/main.js"></script>
    </body>

</html>