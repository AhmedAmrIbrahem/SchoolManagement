<!-- Footer opened -->

<style>
    footer {
        text-align: center;
    }

    .footer-link {
        color: #0d6efd;
        text-decoration: none;
        font-weight: 600;
    }

    .footer-link:hover {
        color: #0a58ca;
        text-decoration: underline;
    }
</style>

<footer class="bg-white p-4">
    <div class="row">
        <div class="col-12">
            <div class="text-center">
                <p class="mb-0">
                    &copy; Copyright
                    <span id="copyright"></span>.
                    <a href="https://ahmedamribrahem.github.io/CV/" class="footer-link" target="_blank">
                        Ahmed Amr
                    </a>
                    All Rights Reserved.
                </p>
            </div>
        </div>
    </div>
</footer>

<script>
    document.getElementById('copyright').textContent = new Date().getFullYear();
</script>
<!-- Footer closed -->
