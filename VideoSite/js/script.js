if (typeof jQuery == 'undefined') {
    let script = document.createElement('script');
    script.src = "https://code.jquery.com/jquery-3.6.0.min.js";
    document.head.appendChild(script);
  }
  
  $(document).ready(function () {
  
    $('.rating').each(function () {
      const rating = $(this).data('rating');
      let stars = '';
      for (let i = 1; i <= 5; i++) {
        stars += i <= rating ? '⭐' : '☆';
      }
      $(this).html(stars);
    });
  
    const currentPage = window.location.pathname.split("/").pop();
    $('.main-nav a').each(function () {
      if ($(this).attr('href').includes(currentPage)) {
        $(this).addClass('active');
      }
    });
  
    $('form').on('submit', function (e) {
      const requiredInputs = $(this).find('input[required], textarea[required]');
      let valid = true;
  
      requiredInputs.each(function () {
        if (!$(this).val().trim()) {
          $(this).css('border', '2px solid red');
          valid = false;
        } else {
          $(this).css('border', '');
        }
      });
  
      if (!valid) {
        e.preventDefault();
        alert('Please fill out all required fields.');
      }
    });
  
  });
  