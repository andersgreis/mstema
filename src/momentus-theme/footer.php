<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>Momentus Shift</h4>
                <p style="color: rgba(255,255,255,0.8); font-size: var(--text-sm); margin-bottom: var(--space-4);">
                    Gennemslagskraft for ledere, specialister og organisationer
                </p>
                <p style="color: rgba(255,255,255,0.6); font-size: var(--text-sm);">
                    Anders Greis<br>
                    Facilitator, konsulent og retoriker
                </p>
            </div>
            
            <div>
                <h4>Ydelser</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/ledere')); ?>">Ledere</a></li>
                    <li><a href="<?php echo esc_url(home_url('/specialister')); ?>">Specialister</a></li>
                    <li><a href="<?php echo esc_url(home_url('/organisationsudvikling')); ?>">Organisationsudvikling</a></li>
                    <li><a href="<?php echo esc_url(home_url('/vidensbank')); ?>">Vidensbank</a></li>
                </ul>
            </div>
            
            <div>
                <h4>Kontakt</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Book en samtale</a></li>
                    <li><a href="<?php echo esc_url(home_url('/om-mig')); ?>">Om Anders</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog')); ?>">Blog</a></li>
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
