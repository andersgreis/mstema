<?php
/**
 * Template for the front page
 */
get_header();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Gennemslagskraft for ledere, specialister og organisationer</h1>
            <p class="hero-subtitle">
                Momentus Shift hjælper eksperter, ledere og organisationer med at omsætte deres dybeste viden og vigtigste visioner til målbar værdi og varig forandring
            </p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn-accent">Book en aftale</a>
                <a href="<?php echo esc_url(home_url('/om-mig')); ?>" class="btn btn-outline" style="border-color: white; color: white;">Læs mere</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/anders-greis.png'); ?>" 
                 alt="Anders Greis - Facilitator, konsulent og retoriker"
                 onerror="this.style.display='none'">
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Momentus Shift hjælper</h2>
            <p>Specialister, ledere og organisationer med at styrke deres gennemslagskraft</p>
        </div>
        
        <div class="grid grid-3">
            <div class="card">
                <div class="card-icon">👔</div>
                <h3>Ledere & Ledelse</h3>
                <p>Har du gennemslagskraft som leder? Vi træner din evne til at kommunikere visioner og skabe følgeskab.</p>
                <a href="<?php echo esc_url(home_url('/ledere')); ?>" class="btn btn-primary" style="margin-top: var(--space-4);">Læs mere</a>
            </div>
            
            <div class="card">
                <div class="card-icon">🔬</div>
                <h3>Specialister & Teams</h3>
                <p>Effektiv kommunikation i teams. Gør din viden tilgængelig og skab resultater gennem klar formidling.</p>
                <a href="<?php echo esc_url(home_url('/specialister')); ?>" class="btn btn-primary" style="margin-top: var(--space-4);">Læs mere</a>
            </div>
            
            <div class="card">
                <div class="card-icon">🏢</div>
                <h3>Organisationsudvikling</h3>
                <p>Udvikling båret af kommunikation. Vi hjælper organisationer med at navigere forandringer.</p>
                <a href="<?php echo esc_url(home_url('/organisationsudvikling')); ?>" class="btn btn-primary" style="margin-top: var(--space-4);">Læs mere</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section" style="background: var(--color-surface);">
    <div class="container">
        <div class="section-header">
            <h2>Det siger kunderne</h2>
        </div>
        
        <div class="grid grid-2">
            <div class="testimonial">
                <p class="testimonial-text">
                    "Anders er en fremragende formidler og skaber øjeblikkeligt tillid til de folk, han arbejder med. Han kommer med relevante værktøjer, der kan bruges fremadrettet."
                </p>
                <p class="testimonial-author">— Leder, BioInnovation Institute</p>
            </div>
            
            <div class="testimonial">
                <p class="testimonial-text">
                    "Vi hyrede Anders til at løfte vores arbejde med frivillige. Han gav os et kæmpe løft og formåede at gøre oplægget relaterbart."
                </p>
                <p class="testimonial-author">— Kalundborg Kommune</p>
            </div>
            
            <div class="testimonial">
                <p class="testimonial-text">
                    "Anders fra Momentus Shift kan det der med at gøre dig skarp, så du får noget ud af din kommunikation. Han kan få dig til at brænde igennem."
                </p>
                <p class="testimonial-author">— Specialist, privat virksomhed</p>
            </div>
            
            <div class="testimonial">
                <p class="testimonial-text">
                    "Samarbejdet med Anders Greis har været tillidsfuldt og præget af høj faglighed og ærlighed. Anders er god til at lytte og kommer med gode værktøjer."
                </p>
                <p class="testimonial-author">— Leder, offentlig organisation</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background: var(--color-primary); color: white; text-align: center;">
    <div class="container">
        <h2 style="color: white; margin-bottom: var(--space-4);">Klar til at styrke din gennemslagskraft?</h2>
        <p style="color: rgba(255,255,255,0.9); margin-bottom: var(--space-8); max-width: 600px; margin-left: auto; margin-right: auto;">
            Book en gratis og uforpligtende samtale, hvor vi kan tale om dine udfordringer og muligheder.
        </p>
        <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn-accent" style="font-size: var(--text-base); padding: var(--space-4) var(--space-8);">Book en gratis samtale</a>
    </div>
</section>

<?php
get_footer();
