<?php
/**
 * Homepage.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'صنعت را به حرکت درمی‌آوریم؛ آینده را مهندسی می‌کنیم.',
	'PIONER توربین‌های گازی و بخار، کمپرسورها، پمپ‌ها و تجهیزات تولید برق را برای صنعت انرژی و صنایع سنگین مهندسی و تولید می‌کند.',
	mt_img_url( 'hero-power-plant' )
);

$mt_stats     = mt_config( 'stats', array() );
$mt_caps      = mt_config( 'capabilities', array() );
$mt_tech      = mt_config( 'technology', array() );
$mt_quality   = mt_config( 'quality', array() );
$mt_products  = mt_posts( 'mt_product', 6 );
$mt_projects  = mt_posts( 'mt_project', 3 );
$mt_articles  = mt_posts( 'mt_article', 3 );
$mt_areas     = mt_config( 'nav.0.mega' );

$mt_view = 'home';

ob_start();
?>

<!-- 01 · Hero -->
<section class="mt-hero" data-hero data-section="نمای کلی">
	<div class="mt-hero__media" aria-hidden="true">
		<?php echo mt_img( 'hero-power-plant', '', array( 'eager' => true, 'sizes' => '100vw', 'class' => 'mt-hero__img' ) ); // phpcs:ignore ?>
	</div>
	<div class="mt-hero__grade" aria-hidden="true"></div>
	<div class="mt-hero__grid" aria-hidden="true"></div>

	<div class="mt-shell mt-hero__inner">
		<div class="mt-hero__top">
			<p class="mt-mono">از سال <?php echo esc_html( mt_config( 'brand.founded', '1997' ) ); ?> — 42 کشور</p>
			<p class="mt-mono mt-hero__top-right">ISO 9001 · IEC · API</p>
		</div>

		<div class="mt-hero__body">
			<h1 class="mt-hero__title">
				<span class="mt-hero__line">صنعت را به حرکت درمی‌آوریم.</span>
				<span class="mt-hero__line mt-hero__line--accent">آینده را مهندسی می‌کنیم.</span>
			</h1>

			<div class="mt-hero__foot">
				<p class="mt-hero__lead">
					مهندسی پیشرفته، فناوری انرژی و سیستم‌های صنعتی با کارایی بالا — طراحی، ساخت و سرویس، همه توسط یک تیم.
				</p>
				<div class="mt-hero__actions">
					<a class="mt-btn mt-btn--lg" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">
						مشاهده راهکارها<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
					</a>
					<a class="mt-btn mt-btn--ghost mt-btn--lg" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">
						آشنایی با پروژه‌ها
					</a>
				</div>
			</div>
		</div>
	</div>

	<div class="mt-hero__scroll" aria-hidden="true">
		<span class="mt-mono">برای شروع اسکرول کنید</span>
		<span class="mt-hero__scroll-line"></span>
	</div>

	<div class="mt-shell">
		<dl class="mt-hero__stats">
			<?php foreach ( array_slice( $mt_stats, 0, 4 ) as $stat ) : ?>
				<div class="mt-hero__stat">
					<dt class="mt-mono"><?php echo esc_html( $stat['label'] ); ?></dt>
					<dd><span class="mt-count" data-count="<?php echo esc_attr( $stat['value'] ); ?>"><?php echo esc_html( $stat['value'] ); ?></span><span class="mt-hero__stat-suffix"><?php echo esc_html( $stat['suffix'] ); ?></span></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<!-- 02 · Company introduction -->
<section class="mt-section" data-section="درباره ما">
	<div class="mt-shell mt-intro">
		<div class="mt-intro__text reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">01</span>
				<span class="mt-eyebrow">درباره ما</span>
			</div>
			<h2 class="mt-title">تعالی مهندسی.<br>نوآوری صنعتی.</h2>
			<p class="mt-lead">
				PIONER ماشین‌آلات دواری را طراحی، تولید و سرویس می‌کند که صنعت انرژی و صنایع سنگین به آن وابسته‌اند — توربین‌های گازی و بخار، کمپرسورها، پمپ‌ها و پکیج‌های کامل تولید برق.
			</p>
			<p class="mt-body">
				مهندسی، ساخت و خدمات در یک شرکت قرار دارند؛ یعنی یک تیم پاسخگوی طراحی حرارتی، تلرانس ماشین‌کاری و رفتار ماشین ده سال پس از تحویل است. از کارکرد شروع می‌کنیم، نه از کاتالوگ: هر پروژه با موازنه حرارتی و جرمی آغاز و با آزمون عملکرد پایان می‌یابد.
			</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'about' ) ); ?>">بیشتر درباره شرکت<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>

		<figure class="mt-intro__media reveal">
			<?php echo mt_img( 'turbine-rotor', 'روتور کمپرسور محوری در مرحله مونتاژ', array( 'sizes' => '(max-width: 900px) 100vw, 45vw' ) ); // phpcs:ignore ?>
			<figcaption class="mt-mono">
				<span>مونتاژ روتور</span>
				<span>کارخانه تولید، یکاترینبورگ</span>
			</figcaption>
		</figure>
	</div>
</section>

<!-- 03 · Business areas -->
<section class="mt-section mt-section--tight" data-section="حوزه‌های کسب‌وکار">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '02',
				'label'      => 'کسب‌وکار اصلی',
				'title'      => 'تجهیزات برای صنایعی که نمی‌توانند متوقف شوند.',
				'lead'       => 'شش خط محصول، یک سازمان مهندسی. هر خط با سیستم کنترل، مستندات و برنامه سرویس خودش تحویل می‌شود.',
				'link'       => mt_page_url( 'products' ),
				'link_label' => 'همه محصولات',
			)
		);
		?>

		<div class="mt-areas">
			<?php
			$mt_area_images = array( 'turbine-rotor', 'compressor', 'pumps', 'turbine-hall', 'plant-pipes', 'data-center' );
			$mt_area_links  = array(
				'products/?category=gas-steam-turbines',
				'products/?category=industrial-compressors',
				'products/?category=pumps-fluid-systems',
				'products/?category=power-generation',
				'products/?category=industrial-engineering',
				'products/?category=automation-digital',
			);
			$mt_i = 0;
			foreach ( $mt_areas['columns'] as $column ) :
				foreach ( $column['items'] as $item ) :
					$mt_img_key = $mt_area_images[ $mt_i % 6 ];
					$mt_url     = $mt_area_links[ $mt_i % 6 ];
					$mt_i++;
					?>
					<a class="mt-area reveal" href="<?php echo esc_url( mt_link( $mt_url ) ); ?>">
						<span class="mt-area__media">
							<?php echo mt_img( $mt_img_key, $item[0], array( 'sizes' => '(max-width: 900px) 100vw, 33vw' ) ); // phpcs:ignore ?>
							<span class="mt-scan" aria-hidden="true"></span>
						</span>
						<span class="mt-area__body">
							<span class="mt-mono mt-area__index"><?php echo esc_html( str_pad( (string) $mt_i, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="mt-area__title"><?php echo esc_html( $item[0] ); ?></span>
							<span class="mt-area__link">مشاهده<?php echo mt_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</span>
					</a>
					<?php
				endforeach;
			endforeach;
			?>
		</div>
	</div>
</section>

<!-- 04 · Featured products -->
<section class="mt-section mt-section--flush" data-section="محصولات">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '03',
				'label'      => 'ماتریس مشخصات',
				'title'      => 'تجهیزات شاخص.',
				'lead'       => 'ارقام راهنما هستند و در مرحله پیشنهاد بر اساس کارکرد پروژه تأیید می‌شوند. هر واحد با برگه داده فنی خودش ارسال می‌شود.',
				'link'       => mt_page_url( 'products' ),
				'link_label' => 'کاتالوگ محصولات',
			)
		);
		?>
	</div>

	<div class="mt-rail-wrap">
		<div class="mt-rail" data-rail>
			<?php
			if ( $mt_products->have_posts() ) :
				while ( $mt_products->have_posts() ) :
					$mt_products->the_post();
					mt_partial( 'card-product', array( 'post' => get_post(), 'variant' => 'strip' ) );
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
		<div class="mt-shell mt-rail__controls">
			<div class="mt-rail__buttons">
				<button class="mt-icon-btn mt-icon-btn--bordered" type="button" data-rail-prev aria-label="محصولات پیشین">
					<?php echo mt_icon( 'arrow-left' ); // phpcs:ignore ?>
				</button>
				<button class="mt-icon-btn mt-icon-btn--bordered" type="button" data-rail-next aria-label="محصولات بعدی">
					<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
				</button>
			</div>
			<p class="mt-mono mt-rail__hint">برای مرور کاتالوگ بکشید یا از کلیدهای جهت استفاده کنید</p>
		</div>
	</div>
</section>

<!-- 05 · Capabilities -->
<section class="mt-section" data-section="توانمندی‌ها">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '04',
				'label'      => 'توانمندی مهندسی',
				'title'      => 'هشت تخصص، یک تیم پاسخگو.',
				'lead'       => 'طراحی، ساخت و خدمات میدانی به سیلوهای جداگانه واگذار نمی‌شوند. مهندسی که محاسبه را امضا می‌کند، گزارش آزمون را هم امضا می‌کند.',
			)
		);
		?>
		<div class="mt-caps">
			<?php foreach ( $mt_caps as $i => $cap ) : ?>
				<div class="mt-cap reveal">
					<div class="mt-cap__top">
						<span class="mt-mono"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<?php echo mt_icon( $cap[2], 'mt-cap__icon' ); // phpcs:ignore ?>
					</div>
					<h3 class="mt-cap__title"><?php echo esc_html( $cap[0] ); ?></h3>
					<p class="mt-cap__text"><?php echo esc_html( $cap[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 06 · Featured projects -->
<section class="mt-section mt-section--alt" data-section="پروژه‌ها">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '05',
				'label'      => 'نمونه کارها',
				'title'      => 'پروژه‌هایی که با مگاوات و زمان کار سنجیده می‌شوند.',
				'lead'       => 'برای هر پروژه یک پرونده: دامنه کار، محدودیت‌ها، آنچه واقعاً تحویل شد و چگونه سنجیده شد.',
				'link'       => mt_page_url( 'projects' ),
				'link_label' => 'همه پروژه‌ها',
			)
		);
		?>
		<div class="mt-projects">
			<?php
			$mt_p_index = 0;
			if ( $mt_projects->have_posts() ) :
				while ( $mt_projects->have_posts() ) :
					$mt_projects->the_post();
					mt_partial( 'card-project', array( 'post' => get_post(), 'size' => 0 === $mt_p_index ? 'wide' : 'stack' ) );
					$mt_p_index++;
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- 07 · Technology -->
<section class="mt-section" data-section="فناوری">
	<div class="mt-shell mt-tech">
		<div class="mt-tech__text reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">06</span>
				<span class="mt-eyebrow">فناوری و نوآوری</span>
			</div>
			<h2 class="mt-title">برای هر ماشینی که ارسال می‌کنیم، یک دوقلوی دیجیتال.</h2>
			<p class="mt-lead">
				شبیه‌سازی طراحی را تعیین می‌کند و پایش آن را در سرویس اثبات می‌کند. همان مدل، ماشین را از تخته نقشه تا کف کارخانه همراهی می‌کند.
			</p>
			<ul class="mt-tech__list">
				<?php foreach ( array_slice( $mt_tech, 0, 3, true ) as $mt_ti => $item ) : ?>
					<li>
						<span class="mt-mono"><?php echo esc_html( str_pad( (string) ( $mt_ti + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span>
							<strong><?php echo esc_html( $item['title'] ); ?></strong>
							<?php echo esc_html( $item['text'] ); ?>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'technology' ) ); ?>">مرور فناوری‌ها<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>

		<div class="mt-tech__media reveal">
			<?php echo mt_img( 'data-center', 'زیرساخت پلتفرم پایش', array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<div class="mt-tech__panel">
				<p class="mt-mono">دوقلوی دیجیتال / زنده</p>
				<dl>
					<div><dt>دقت مدل</dt><dd>±2.5%</dd></div>
					<div><dt>کانال‌های سنسور</dt><dd>480</dd></div>
					<div><dt>افق پیش‌بینی</dt><dd>21 روز</dd></div>
				</dl>
				<p class="mt-mono mt-tech__panel-note">توربین GT-250 · واحد 04 · سورگوت</p>
			</div>
		</div>
	</div>
</section>

<!-- 08 · Statistics -->
<section class="mt-stats" data-section="در یک نگاه">
	<div class="mt-shell">
		<div class="mt-stats__head">
			<p class="mt-eyebrow">در یک نگاه</p>
			<p class="mt-mono">ارقام نمایش‌داده‌شده جای‌نگهدار و قابل ویرایش‌اند</p>
		</div>
		<dl class="mt-stats__grid">
			<?php foreach ( $mt_stats as $stat ) : ?>
				<div class="mt-stats__item">
					<dd>
						<span class="mt-count" data-count="<?php echo esc_attr( $stat['value'] ); ?>"><?php echo esc_html( $stat['value'] ); ?></span><span class="mt-stats__suffix"><?php echo esc_html( $stat['suffix'] ); ?></span>
					</dd>
					<dt class="mt-mono"><?php echo esc_html( $stat['label'] ); ?></dt>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<!-- 09 · Quality & sustainability -->
<section class="mt-section" data-section="کیفیت">
	<div class="mt-shell mt-quality">
		<div class="mt-quality__intro reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">07</span>
				<span class="mt-eyebrow">کیفیت و پایداری</span>
			</div>
			<h2 class="mt-title">ساخته‌شده برای بازرسی.</h2>
			<p class="mt-lead">
				کیفیت یک توالی مستند است، نه یک بررسی پایانی. هر ماشین برنامه بازرسی و آزمونی دارد که مشتری می‌تواند در هر مرحله آن را ممیزی کند.
			</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'about' ) ); ?>#quality">استانداردها و گواهی‌ها<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<div class="mt-quality__grid">
			<?php foreach ( $mt_quality as $item ) : ?>
				<div class="mt-quality__item reveal">
					<?php echo mt_icon( $item[2], 'mt-quality__icon' ); // phpcs:ignore ?>
					<h3><?php echo esc_html( $item[0] ); ?></h3>
					<p><?php echo esc_html( $item[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 10 · News -->
<section class="mt-section mt-section--alt" data-section="مقالات">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '08',
				'label'      => 'اخبار و مقالات',
				'title'      => 'یادداشت‌های مهندسی از میدان عمل.',
				'lead'       => 'مقالاتی درباره رفتار تجهیزات، اجرای پروژه و داده‌ای که پشت هر دو قرار دارد.',
				'link'       => mt_page_url( 'news' ),
				'link_label' => 'همه مقالات',
			)
		);
		?>
		<div class="mt-articles">
			<?php
			if ( $mt_articles->have_posts() ) :
				while ( $mt_articles->have_posts() ) :
					$mt_articles->the_post();
					mt_partial( 'card-article', array( 'post' => get_post() ) );
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<?php mt_partial( 'cta' ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
