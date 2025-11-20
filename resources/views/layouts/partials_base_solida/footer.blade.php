<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="footer__brand">
			<div class="footer__logo">
				<img src="{{ asset('images/Logo.png') }}" alt="Logo" loading="lazy" decoding="async" fetchpriority="low">
			</div>
			<p>Transparencia, respaldo y atención personalizada</p>
		</div>

		<div class="footer__col">
			<h4>Socials</h4>
			<div class="footer__socials">
				<a href="#" aria-label="Facebook"></a>
				<a href="#" aria-label="Linkedin"></a>
				<a href="https://www.instagram.com/habituschile/" aria-label="Instagram" target="_blank" rel="noopener noreferrer"></a>
			</div>
		</div>

		<div class="footer__col">
			<h4>Recursos</h4>
			<ul style="list-style:none; padding:0; margin:0;">
				<li><a href="{{ route('contactanos') }}">Contáctanos</a></li>
				<li><a href="{{ route('servicios') }}">Servicios</a></li>
                <li><a href="{{ route('quienes_somos') }}">Quiénes somos</a></li>
			</ul>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div>Derechos reservados</div>
		<div>2025</div>
	</div>
</footer>



