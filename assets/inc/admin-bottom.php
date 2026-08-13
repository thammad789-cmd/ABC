<script src="../assets/js/plugins/popper.min.js"></script>
<script src="../assets/js/plugins/simplebar.min.js"></script>
<script src="../assets/js/plugins/bootstrap.min.js"></script>
<script src="../assets/js/fonts/custom-font.js"></script>
<script src="../assets/js/pcoded.js"></script>
<script src="../assets/js/plugins/feather.min.js"></script>




<script>
layout_change('light');
</script>




<script>
change_box_container('false');
</script>



<script>
layout_rtl_change('false');
</script>


<script>
preset_change("preset-1");
</script>


<script>
font_change("Public-Sans");
</script>



<!-- [Page Specific JS] start -->
<!-- datatable Js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="../assets/js/plugins/jquery.dataTables.min.js"></script>
<script src="../assets/js/plugins/dataTables.bootstrap5.min.js"></script>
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
// [ Zero Configuration ] start
$('#simpletable').DataTable();

// [ Default Ordering ] start
$('#order-table').DataTable({
    order: [
        [3, 'desc']
    ]
});

// [ Multi-Column Ordering ]
$('#multi-colum-dt').DataTable({
    columnDefs: [{
            targets: [0],
            orderData: [0, 1]
        },
        {
            targets: [1],
            orderData: [1, 0]
        },
        {
            targets: [4],
            orderData: [4, 0]
        }
    ]
});

// [ Complex Headers ]
$('#complex-dt').DataTable();

// [ DOM Positioning ]
$('#DOM-dt').DataTable({
    dom: '<"top"i>rt<"bottom"flp><"clear">'
});

// [ Alternative Pagination ]
$('#alt-pg-dt').DataTable({
    pagingType: 'full_numbers'
});

// [ Scroll - Vertical ]
$('#scr-vrt-dt').DataTable({
    scrollY: '200px',
    scrollCollapse: true,
    paging: false
});

// [ Scroll - Vertical, Dynamic Height ]
$('#scr-vtr-dynamic').DataTable({
    scrollY: '50vh',
    scrollCollapse: true,
    paging: false
});

// [ Language - Comma Decimal Place ]
$('#lang-dt').DataTable({
    language: {
        decimal: ',',
        thousands: '.'
    }
});
// Fade out the element with class 'msg' after 3 seconds (3000 ms)
$(document).ready(function() {
    $(".msg").fadeOut(3000);
});
</script>
<!-- [Page Specific JS] end -->
</body>
<!-- [Body] end -->

</html>