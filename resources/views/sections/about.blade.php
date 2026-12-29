<section class="about" aria-labelledby="about-title">
    <div class="about__pane" data-mask><div data-parallax="9"><x-photo name="about-facial" :width="1600" :height="2000" sizes="(min-width: 1024px) 60vw, 110vw" alt="A treatment mask being brushed onto a patient’s face" /></div></div>
    <div class="about__body">
        <h2 id="about-title" data-lines>Healthy skin should be available to all.</h2>
        <div class="about__text" data-reveal>
            <p>{{ config('clinic.doctor.philosophy') }}</p>
            <p>{{ config('clinic.doctor.return') }}</p>
            <p class="about__sign">{{ config('clinic.doctor.name') }}</p>
        </div>
        <div class="about__photos">
            <div class="about__photo" data-drift="-20"><x-photo name="about-cream" :width="900" :height="1125" sizes="(min-width: 1024px) 18vw, 44vw" alt="Cream being brushed onto a cheek" /></div>
            <div class="about__photo" data-drift="-70"><x-photo name="about-serum" :width="900" :height="1125" sizes="(min-width: 1024px) 18vw, 44vw" alt="A gloved hand placing a drop of serum on a patient’s skin" /></div>
        </div>
    </div>
</section>
