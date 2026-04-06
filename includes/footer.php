</div><!-- /.container -->
</div><!-- /.page-wrapper -->

<footer class="site-footer">
    <div class="footer-inner">
        <span class="footer-copy">
            &copy; <?= date('Y') ?> <strong>NomNom Canteen</strong> &mdash; 17DIT24F1041 THAQIF FAHMI
        </span>
    </div>
</footer>

<style>
.site-footer {
    background: var(--brand-primary, #1a1a2e);
    padding: 1rem 1.5rem;
    margin-top: auto;
}
.footer-inner {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    text-align: center;
    gap: 0.5rem;
}
.footer-copy {
    color: rgba(255, 255, 255, 0.45);
    font-size: 0.8rem;
    letter-spacing: 0.3px;
}
.footer-copy strong {
    color: var(--brand-accent, #e8b86d);
    font-weight: 600;
}

/* Responsive */
@media (max-width: 576px) {
    .site-footer {
        padding: 0.85rem 1rem;
    }
    .footer-copy {
        font-size: 0.72rem;
    }
}
</style>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>