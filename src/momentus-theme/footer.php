<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>Momentus Shift</h4>
                <p style="margin-bottom: var(--space-4);">
                    Vi faciliterer trygge forløb, hvor alle er med, og giver værktøjer, I kan bruge dagen efter.
                </p>
                <p>
                    Anders Greis<br>
                    Facilitator, konsulent og retoriker
                </p>
            </div>
            
            <div>
                <h4>Forløb</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/ledere')); ?>">Lederudvikling</a></li>
                    <li><a href="<?php echo esc_url(home_url('/specialister')); ?>">Samarbejde</a></li>
                    <li><a href="<?php echo esc_url(home_url('/organisationsudvikling')); ?>">Organisationsudvikling</a></li>
                </ul>
            </div>
            
            <div>
                <h4>Kontakt</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Book et møde</a></li>
                    <li><a href="<?php echo esc_url(home_url('/om-mig')); ?>">Om Anders</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog')); ?>">Vidensbank</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Momentus Shift ApS. Alle rettigheder forbeholdes.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
