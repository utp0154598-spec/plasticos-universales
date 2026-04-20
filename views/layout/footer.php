<?php
// views/layout/footer.php - partial footer con estilos inline para independencia
?>
<style>
	.app-footer {
		margin-top: 2.5rem;
		padding: 18px 0;
		border-top: 1px solid rgba(0,0,0,0.06);
		background: transparent;
	}

	.footer-inner {
		max-width: 1400px;
		margin: 0 auto;
		text-align: center;
		color: #6b7280;
		font-size: 0.95rem;
		line-height: 1.4;
		padding: 0 16px;
	}

	@media (max-width: 768px) {
		.footer-inner { font-size: 0.9rem; }
	}
</style>

<footer class="app-footer">
	<div class="footer-inner">&copy; <?php echo date('Y'); ?> Plásticos Universales. Todos los derechos reservados.</div>
</footer>
