<?php
/**
 * Template Name: Partnerships
 *
 * @package Central_Strategies
 */

if (!defined('ABSPATH')) {
    exit;
}

$cs_partner_img = get_template_directory_uri() . '/assets/images/partners/';

$cs_partners = array(
    array(
        'name'     => 'Databricks',
        'category' => __('Data, Analytics & AI', 'central-strategies'),
        'summary'  => __('Databricks brings data engineering, analytics, and AI together on one platform. Our partnership strengthens the tools and expertise available to help clients put their data to work.', 'central-strategies'),
        'url'      => 'https://www.databricks.com/',
        'link'     => __('Explore Databricks', 'central-strategies'),
        'image'    => $cs_partner_img . 'databricks.png',
        'width'    => 500,
        'height'   => 504,
        'alt'      => __('Databricks Brickbuilder Partner Network, Bronze', 'central-strategies'),
        'logo'     => 'max-h-[9.5rem] w-auto',
    ),
    array(
        'name'     => 'BMC',
        'category' => __('Enterprise Automation', 'central-strategies'),
        'summary'  => __('BMC’s enterprise software supports workflow orchestration, automation, and mainframe modernization. These capabilities complement our focus on improving the reliability and efficiency of complex IT environments.', 'central-strategies'),
        'url'      => 'https://www.bmc.com/',
        'link'     => __('Explore BMC', 'central-strategies'),
        'image'    => $cs_partner_img . 'bmc.png',
        'width'    => 537,
        'height'   => 540,
        'alt'      => __('BMC Partner', 'central-strategies'),
        'logo'     => 'max-h-[9.5rem] w-auto rounded-2xl',
    ),
    array(
        'name'     => 'SkillBridge',
        'category' => __('Military Career Transition', 'central-strategies'),
        'summary'  => __('Our participation in SkillBridge reflects our commitment to transitioning service members. The program connects military experience with practical civilian training and career development opportunities.', 'central-strategies'),
        'url'      => 'https://www.skillbridge.mil/',
        'link'     => __('Explore SkillBridge', 'central-strategies'),
        'image'    => $cs_partner_img . 'skillbridge.png',
        'width'    => 1007,
        'height'   => 274,
        'alt'      => __('DoD SkillBridge', 'central-strategies'),
        'logo'     => 'max-h-[5.5rem] w-full',
    ),
);

get_header();
?>

<main id="primary" class="site-main bg-white">
  <section class="pt-32 lg:pt-40 pb-16 lg:pb-20" aria-labelledby="partnerships-heading">
    <div class="max-w-site mx-auto px-5 lg:px-8">
      <div class="max-w-3xl mx-auto text-center" data-animate="fade-up">
        <p class="inline-flex items-center gap-3 text-cs-600 text-xs font-bold uppercase tracking-[0.2em]">
          <span class="w-8 h-px bg-cs-600" aria-hidden="true"></span>
          <?php esc_html_e('Technology & Talent', 'central-strategies'); ?>
          <span class="w-8 h-px bg-cs-600" aria-hidden="true"></span>
        </p>
        <h1 id="partnerships-heading" class="mt-5 text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight text-balance">
          <?php esc_html_e('Our Partnerships.', 'central-strategies'); ?>
        </h1>
        <p class="mt-5 text-base sm:text-lg text-slate-500 leading-relaxed">
          <?php esc_html_e('Our partnerships strengthen the technology and talent behind our work, helping clients address complex challenges and service members prepare for civilian careers.', 'central-strategies'); ?>
        </p>
      </div>

      <div class="mt-12 lg:mt-14 grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6" data-stagger>
        <?php foreach ($cs_partners as $cs_partner_index => $cs_partner) : ?>
          <article class="flex flex-col rounded-xl border border-slate-200 bg-white px-6 pt-8 pb-7 lg:px-7" data-animate="fade-up">
            <div class="flex h-40 items-center justify-center">
              <img
                src="<?php echo esc_url($cs_partner['image']); ?>"
                alt="<?php echo esc_attr($cs_partner['alt']); ?>"
                width="<?php echo (int) $cs_partner['width']; ?>"
                height="<?php echo (int) $cs_partner['height']; ?>"
                class="<?php echo esc_attr($cs_partner['logo']); ?> object-contain"
                decoding="async"
                loading="<?php echo $cs_partner_index === 0 ? 'eager' : 'lazy'; ?>"
              />
            </div>
            <p class="mt-6 text-[11px] font-bold uppercase tracking-[0.16em] text-cs-600">
              <?php echo esc_html($cs_partner['category']); ?>
            </p>
            <h2 class="mt-2 text-xl font-extrabold text-slate-900">
              <?php echo esc_html($cs_partner['name']); ?>
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-500">
              <?php echo esc_html($cs_partner['summary']); ?>
            </p>
            <a
              href="<?php echo esc_url($cs_partner['url']); ?>"
              class="mt-auto pt-6 inline-flex w-fit text-sm font-semibold text-cs-600 underline underline-offset-4 decoration-cs-600/70 hover:text-cs-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-cs-600"
              target="_blank"
              rel="noopener noreferrer"
            >
              <?php echo esc_html($cs_partner['link']); ?>
              <span class="sr-only"><?php esc_html_e('(opens in a new tab)', 'central-strategies'); ?></span>
            </a>
          </article>
        <?php endforeach; ?>
      </div>

      <p class="mt-8 text-center text-xs leading-relaxed text-slate-400 max-w-3xl mx-auto">
        <?php esc_html_e('SkillBridge participation does not imply U.S. Government endorsement of Central Strategies or its services.', 'central-strategies'); ?>
      </p>
    </div>
  </section>

  <section class="pb-16 lg:pb-24" aria-labelledby="partnerships-contact-heading">
    <div class="max-w-site mx-auto px-5 lg:px-8">
      <div class="flex flex-col gap-6 rounded-xl border border-slate-200 bg-[#f7f8fa] px-6 py-7 sm:flex-row sm:items-center sm:justify-between lg:px-8 lg:py-8" data-animate="fade-up">
        <div>
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-cs-600">
            <?php esc_html_e('Connect with our team', 'central-strategies'); ?>
          </p>
          <h2 id="partnerships-contact-heading" class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
            <?php esc_html_e('Work with Central Strategies.', 'central-strategies'); ?>
          </h2>
        </div>
        <a href="<?php echo esc_url(cs_contact_url()); ?>" class="inline-flex shrink-0 items-center justify-center px-7 py-3 bg-cs-600 text-white text-[13px] font-bold uppercase tracking-wider rounded hover:bg-cs-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cs-600 transition-colors">
          <?php esc_html_e('Contact Us', 'central-strategies'); ?>
        </a>
      </div>
    </div>
  </section>
</main>

<?php
get_footer();
