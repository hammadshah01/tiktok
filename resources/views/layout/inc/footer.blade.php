
  <script>
    document.addEventListener("DOMContentLoaded", function () {
        const token = localStorage.getItem("token");
        if (token) {
            document.getElementById("loginButton").style.display = "none";
        }
    });

</script>

</body>

</html>
