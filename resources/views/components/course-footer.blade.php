<!-- Footer -->
<footer class="footer">
        &copy; 2025 My App. All rights reserved.
    </footer>

    <script>
    function copyCode() {
        // Ambil elemen yang berisi kode
        var codeElement = document.getElementById("htmlCode");
        var textArea = document.createElement("textarea");
        textArea.value = codeElement.innerText;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand("copy");
        document.body.removeChild(textArea);

        // Ubah teks tombol sementara
        var button = event.target;
        button.innerText = "Disalin!";
        setTimeout(function () {
            button.innerText = "Salin";
        }, 2000);
    }
</script>
    </body>
</html>