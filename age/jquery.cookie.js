<script>
  $(document).ready(function () {
    // If cookie is set, hide modal
    if ($.cookie('ageVerified') === 'true') {
      $('#ageModal').hide();
    }

    // Handle button click
    $('#submitBtn').on('click', function () {
      const month = $('#month').val();
      const year = $('#year').val();

      if (!month || !year) {
        alert("Please select both month and year.");
        return;
      }

      const dob = new Date(year, month);
      const today = new Date();
      const ageDate = new Date(today - dob);
      const age = ageDate.getUTCFullYear() - 1970;

      if (age >= 21) {
        // Set cookie for 30 days
        $.cookie('ageVerified', 'true', { expires: 30, path: '/' });
        $('#ageModal').fadeOut();
      } else {
        $('#warningMessage').show();
      }
    });
  });
</script>
