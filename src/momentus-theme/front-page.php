<?php
/**
 * Template for the front page
 * Design baseret på praktikantens PDF-mockup
 */
get_header();
?>

<!-- Hero Section - Split layout -->
<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">Shift dit momentum · til centerchefer og afdelingsledere i kommuner</span>
        <h1>Få dit team til at trække i samme retning, så beslutninger bliver til handling</h1>
        <p class="hero-subtitle">
            Vi faciliterer trygge forløb, hvor alle er med, og giver værktøjer, I kan bruge dagen efter.
        </p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn-primary btn-lg">Book en aftale ›</a>
            <a href="#forloeb" class="btn btn-outline btn-lg">Se de tre forløb</a>
        </div>
    </div>
    <div class="hero-image">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('full'); ?>
        <?php else : ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/anders-greis.png'); ?>" 
                 alt="Anders Greis" 
                 onerror="this.parentElement.innerHTML='<span style="color: var(--color-text-light);">📷 Billede af Anders Greis</span>'">
        <?php endif; ?>
    </div>
</section>

<!-- Logo Strip -->
<section class="logo-strip">
    <div class="container">
        <div class="logo-strip-inner">
            <span style="color: var(--color-text-light); font-size: var(--text-sm);">Hillerød Kommune</span>
            <span style="color: var(--color-text-light); font-size: var(--text-sm);">Hørsholm Kommune</span>
            <span style="color: var(--color-text-light); font-size: var(--text-sm);">Albertslund Kommune</span>
            <span style="color: var(--color-text-light); font-size: var(--text-sm);">Røde Kors</span>
            <span style="color: var(--color-text-light); font-size: var(--text-sm);">Udlændinge- og Integrationsministeriet</span>
            <span style="color: var(--color-text-light); font-size: var(--text-sm);">BII</span>
        </div>
    </div>
</section>

<!-- Tre forløb Section -->
<section class="section" id="forloeb">
    <div class="container">
        <div class="section-header centered">
            <h2>Tre forløb, du kan sige ja til</h2>
            <p>Vi arbejder med fire gear: 1) kende, 2) kunne, 3) beherske, 4) mestre. Forskellige forløb bringer jer til forskellige gear.</p>
        </div>
        
        <div class="grid grid-3">
            <!-- Forløb 1: Lederudvikling -->
            <div class="forloeb-card">
                <div class="forloeb-card-header">
                    <h3>Lederudvikling</h3>
                    <p>Til ledere og ledergrupper</p>
                </div>
                <ul>
                    <li>Facilitering af ledelsesdage og topmøder</li>
                    <li>Træning i kommunikation og beslutninger</li>
                    <li>Individuel sparring</li>
                </ul>
                <div class="gear-progress">
                    <div class="gear-progress-bar">
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment"></div>
                    </div>
                    <span class="gear-progress-label">Gear 1 til 3: kende til beherske</span>
                </div>
                <div class="forloeb-price">Fra [pris] kr.</div>
            </div>
            
            <!-- Forløb 2: Samarbejde -->
            <div class="forloeb-card">
                <div class="forloeb-card-header">
                    <h3>Samarbejde internt og eksternt</h3>
                    <p>Til teams, afdelinger og partnere</p>
                </div>
                <ul>
                    <li>Workshops og procesdesign</li>
                    <li>Fælles aftaler og fælles sprog</li>
                    <li>Opfølgning i hverdagen</li>
                </ul>
                <div class="gear-progress">
                    <div class="gear-progress-bar">
                        <div class="gear-segment"></div>
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment"></div>
                    </div>
                    <span class="gear-progress-label">Gear 2 til 3: kunne til beherske</span>
                </div>
                <div class="forloeb-price">Fra [pris] kr.</div>
            </div>
            
            <!-- Forløb 3: Organisationsudvikling -->
            <div class="forloeb-card">
                <div class="forloeb-card-header">
                    <h3>Udviklingsforløb for organisationen</h3>
                    <p>Til ledelser med en strategi eller forandring</p>
                </div>
                <ul>
                    <li>Et forløb over flere måneder</li>
                    <li>Afklaring, design, gennemførelse og opfølgning</li>
                    <li>Ledergruppe og medarbejdere med</li>
                </ul>
                <div class="gear-progress">
                    <div class="gear-progress-bar">
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment filled"></div>
                        <div class="gear-segment filled"></div>
                    </div>
                    <span class="gear-progress-label">Gear 1 til 4: kende til mestre</span>
                </div>
                <div class="forloeb-price">Fra [pris] kr.</div>
            </div>
        </div>
    </div>
</section>

<!-- Fire trin Section -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header centered">
            <h2>Samme fire trin, hver gang</h2>
        </div>
        
        <div class="grid grid-4">
            <div class="step-card">
                <div class="step-number">1</div>
                <h4>Afklaring</h4>
                <p>Et gratis, uforpligtende møde om, hvor I står.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h4>Tilpasning</h4>
                <p>Forløbet tilpasses jeres team og situation.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h4>Gennemførelse</h4>
                <p>Workshops, træning og facilitering.</p>
            </div>
            <div class="step-card">
                <div class="step-number">4</div>
                <h4>Opfølgning</h4>
                <p>Evaluering før og efter og forslag til næste skridt.</p>
            </div>
        </div>
    </div>
</section>

<!-- Gear Model Section -->
<section class="section">
    <div class="container">
        <div class="section-header centered">
            <h2>Hvor står jeres team i dag?</h2>
            <p>Fire gear fra "kende" til "mestre" – vi møder jer, hvor I er.</p>
        </div>
        
        <div class="grid grid-4">
            <div class="gear-card gear-1">
                <div>
                    <div class="gear-card-label">Gear 1</div>
                    <h4>Kende</h4>
                    <p>Vi ved, hvad der skal besluttes og gøres.</p>
                </div>
                <div class="gear-dashes">
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash"></div>
                    <div class="gear-dash"></div>
                    <div class="gear-dash"></div>
                </div>
            </div>
            
            <div class="gear-card gear-2">
                <div>
                    <div class="gear-card-label">Gear 2</div>
                    <h4>Kunne</h4>
                    <p>Vi kan gøre det med støtte og i trygge rammer.</p>
                </div>
                <div class="gear-dashes">
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash"></div>
                    <div class="gear-dash"></div>
                </div>
            </div>
            
            <div class="gear-card gear-3">
                <div>
                    <div class="gear-card-label">Gear 3</div>
                    <h4>Beherske</h4>
                    <p>Vi gør det i hverdagen, også når det er svært.</p>
                </div>
                <div class="gear-dashes">
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash"></div>
                </div>
            </div>
            
            <div class="gear-card gear-4">
                <div>
                    <div class="gear-card-label">Gear 4</div>
                    <h4>Mestre</h4>
                    <p>Vi hjælper andre med at gøre det.</p>
                </div>
                <div class="gear-dashes">
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash filled"></div>
                    <div class="gear-dash filled"></div>
                </div>
            </div>
        </div>
        
        <p style="text-align: center; margin-top: var(--space-8); color: var(--color-text-secondary); font-size: var(--text-sm);">
            Start med Lederudvikling eller Udviklingsforløb for organisationen. Første skridt er et gratis afklaringsmøde.
        </p>
    </div>
</section>

<!-- Cases Section -->
<section class="section section-alt">
    <div class="container">
        <span class="eyebrow">Kunder og cases</span>
        <div class="section-header">
            <h2>Hvad vi har lavet sammen</h2>
            <p>Typisk fra gear 2 til gear 3.</p>
        </div>
        
        <div class="tab-pills">
            <button class="tab-pill">Lederudvikling</button>
            <button class="tab-pill active">Samarbejde</button>
            <button class="tab-pill">Udviklingsforløb</button>
        </div>
        
        <div class="grid grid-3">
            <div class="case-card">
                <div class="case-card-image">📷 Case-billede</div>
                <div class="case-card-content">
                    <span class="case-card-tag">Kommune</span>
                    <h4>Topmøde, Kalundborg Kommune</h4>
                    <p>Facilitering af strategisk topmøde for ledergruppen.</p>
                    <a href="#" class="case-card-link">Læs casen →</a>
                </div>
            </div>
            
            <div class="case-card">
                <div class="case-card-image">📷 Case-billede</div>
                <div class="case-card-content">
                    <span class="case-card-tag">Kommune</span>
                    <h4>Bæredygtig Frivillighed</h4>
                    <p>Udviklingsforløb for frivilligområdet i Kalundborg.</p>
                    <a href="#" class="case-card-link">Læs casen →</a>
                </div>
            </div>
            
            <div class="case-card">
                <div class="case-card-image">📷 Case-billede</div>
                <div class="case-card-content">
                    <span class="case-card-tag">Ministerium</span>
                    <h4>Koncern HR, UIM</h4>
                    <p>Lederudvikling for Koncern HR i Udlændinge- og Integrationsministeriet.</p>
                    <a href="#" class="case-card-link">Læs casen →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Til jer / Ikke til jer Section -->
<section class="section">
    <div class="container">
        <div class="section-header centered">
            <h2>Og hvem det ikke er til</h2>
        </div>
        
        <div class="grid grid-2">
            <div>
                <h3 style="color: var(--color-primary); margin-bottom: var(--space-4);">Det er til jer, hvis...</h3>
                <ul class="check-list positive">
                    <li>I vil have et team, der trækker i samme retning</li>
                    <li>I er klar til at arbejde med jeres samarbejde</li>
                    <li>I vil have konkrete værktøjer, I kan bruge med det samme</li>
                    <li>I værdsætter trygge rammer og ærlig dialog</li>
                </ul>
            </div>
            <div>
                <h3 style="color: var(--color-text-light); margin-bottom: var(--space-4);">Det er ikke til jer, hvis...</h3>
                <ul class="check-list negative">
                    <li>I leder efter et hurtigt fix uden opfølgning</li>
                    <li>I ikke er klar til at involvere hele teamet</li>
                    <li>I forventer, at konsulenten "fixer" alt for jer</li>
                    <li>I ikke har tid til at prioritere forløbet</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Booking Section -->
<section class="section section-alt" id="booking">
    <div class="container">
        <div class="booking-section">
            <div class="booking-text">
                <h2>Book et møde</h2>
                <h3>Hvilket gear står jeres team i?</h3>
                <p>Book et gratis online møde. Så finder vi sammen ud af, hvor I står, og hvilket forløb der passer.</p>
                <p>Mødet foregår online, og det er helt uforpligtende.</p>
            </div>
            <div class="booking-widget">
                <div class="booking-widget-header">
                    <div class="booking-widget-avatar">AG</div>
                    <div>
                        <h4>Anders Greis</h4>
                        <p>Samarbejdsmøde - online</p>
                    </div>
                </div>
                <div class="booking-widget-meta">
                    <span>🕐 30 min</span>
                    <span>💻 Microsoft Teams</span>
                </div>
                <p style="font-size: var(--text-sm); color: var(--color-text-light); margin-bottom: var(--space-4);">
                    Find en tid i kalenderen til et online møde.
                </p>
                <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    Åbn booking-kalender →
                </a>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
