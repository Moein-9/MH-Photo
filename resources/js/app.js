// Navigation toggle
window.addEventListener('load', function () {
      let main_navigation = document.querySelector('#nav-toggle');
      document.querySelector('#nav-toggle').addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector('sidebar').classList.toggle('toggled');
      });

      document.querySelector('#nav-toggle-close').addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector('sidebar').classList.toggle('toggled');
      });
});


document.addEventListener('DOMContentLoaded', function() {
      // Get a reference to the header element
      var header = document.querySelector('.header'); // Replace '.header' with your header's class or ID
  
      // Function to add the 'scrolled' class to the header when the user scrolls down
      function addScrolledClass() {
          if (window.scrollY > 20) {
              header.classList.add('scrolled');
          } else {
              header.classList.remove('scrolled');
          }
      }
  
      // Attach an event listener to the 'scroll' event
      window.addEventListener('scroll', addScrolledClass);
  
      // Initially check if the user has already scrolled on page load
      addScrolledClass();

      var navToggle = document.getElementById("nav-toggle");
      if (navToggle) {
            navToggle.addEventListener("click", function(e) {
                  console.log('asdasdas')
            })
      }
  });
  