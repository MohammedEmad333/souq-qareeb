<?php
/**
 * Plugin Name: Souq Qareeb Marketing & Ops
 * Description: تعبئة SEO للمنتجات في Yoast، وربط Google Analytics 4 وTidio، وإنشاء صفحة سياسة الخصوصية.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Text Domain: souq-qareeb
 */
defined( 'ABSPATH' ) || exit;

const SQM_OPTION = 'sqm_settings';

/** SEO copy keyed by product slug. Keep claims limited to what each product page already says. */
function sqm_seo_copy() {
    return array(
        'مكتب-دراسة-خشبي-مستعمل' => array(
            'keyword' => 'مكتب دراسة مستعمل',
            'title'   => 'مكتب دراسة مستعمل خشبي بدرجين للطلاب | سوق قريب',
            'desc'    => 'مكتب دراسة مستعمل من الخشب بحالة جيدة، مزوّد بدرجين لتخزين الكتب والأدوات. شاهد الصور والسعر على سوق قريب، منصة الأغراض المستعملة في غزة.',
            'alt'     => 'مكتب دراسة مستعمل من الخشب البني بدرجين جانبيين',
        ),
        'كرسي-مكتب-مستعمل' => array(
            'keyword' => 'كرسي مكتب مستعمل',
            'title'   => 'كرسي مكتب مستعمل بحالة جيدة للدراسة والعمل | سوق قريب',
            'desc'    => 'كرسي مكتب مستعمل بحالة جيدة، بمسندين للذراعين وعجلات، مناسب للدراسة أو العمل من المنزل. تعرّف على السعر والتفاصيل على سوق قريب في غزة.',
            'alt'     => 'كرسي مكتب مستعمل أسود بمسندين للذراعين وقاعدة بعجلات',
        ),
        'حقيبة-مدرسية-مستعملة' => array(
            'keyword' => 'حقيبة مدرسية مستعملة',
            'title'   => 'حقيبة مدرسية مستعملة زرقاء بجيوب متعددة | سوق قريب',
            'desc'    => 'حقيبة مدرسية مستعملة زرقاء بجيوب متعددة، مناسبة لحمل الكتب والمستلزمات الدراسية. اطّلع على الصور والسعر وتفاصيل الحقيبة على سوق قريب في غزة.',
            'alt'     => 'حقيبة مدرسية مستعملة زرقاء بجيب أمامي وحمالتي كتف',
        ),
        'رف-كتب-خشبي-مستعمل' => array(
            'keyword' => 'رف كتب خشبي مستعمل',
            'title'   => 'رف كتب خشبي مستعمل لتنظيم الكتب والمنزل | سوق قريب',
            'desc'    => 'رف كتب خشبي مستعمل بأربع طبقات، مناسب لتنظيم الكتب والأدوات المنزلية في غرفة الدراسة أو الصالون. شاهد الصور والسعر على سوق قريب في غزة.',
            'alt'     => 'رف كتب خشبي مستعمل بأربع طبقات مفتوحة',
        ),
        'مصباح-دراسة-مستعمل' => array(
            'keyword' => 'مصباح دراسة مستعمل',
            'title'   => 'مصباح دراسة مستعمل بذراع قابل للتعديل | سوق قريب',
            'desc'    => 'مصباح دراسة مستعمل أبيض بذراع قابل للتعديل وقاعدة ثابتة، مناسب للمكتب أو طاولة الدراسة. تعرّف على السعر والتفاصيل على سوق قريب في غزة.',
            'alt'     => 'مصباح دراسة مستعمل أبيض مضاء بذراع قابل للتعديل',
        ),
    );
}

function sqm_product_by_slug( $slug ) {
    $post = get_page_by_path( sanitize_title( $slug ), OBJECT, 'product' );
    return $post && 'publish' === $post->post_status ? $post : null;
}

/** Fill only empty fields, so text edited by hand in Yoast is never overwritten. */
function sqm_apply_seo() {
    $changed = 0;
    foreach ( sqm_seo_copy() as $slug => $copy ) {
        $post = sqm_product_by_slug( $slug );
        if ( ! $post ) {
            continue;
        }
        $touched = false;
        foreach ( array( 'focuskw' => 'keyword', 'title' => 'title', 'metadesc' => 'desc' ) as $yoast => $key ) {
            if ( '' === (string) get_post_meta( $post->ID, '_yoast_wpseo_' . $yoast, true ) ) {
                update_post_meta( $post->ID, '_yoast_wpseo_' . $yoast, $copy[ $key ] );
                $touched = true;
            }
        }
        $image = get_post_thumbnail_id( $post );
        if ( $image && '' === (string) get_post_meta( $image, '_wp_attachment_image_alt', true ) ) {
            update_post_meta( $image, '_wp_attachment_image_alt', $copy['alt'] );
            $touched = true;
        }
        if ( $touched ) {
            wp_update_post( array( 'ID' => $post->ID ) ); // Makes Yoast rebuild its index row.
            $changed++;
        }
    }
    return $changed;
}

function sqm_privacy_content() {
    $sections = array(
        ''                         => 'توضّح هذه الصفحة كيف يتعامل متجر سوق قريب مع بياناتك. سوق قريب مشروع أكاديمي تجريبي، والدفع فيه يعمل بوضع Stripe التجريبي فقط ولا تُنفَّذ فيه أي عملية دفع حقيقية.',
        'البيانات التي نجمعها'     => 'عند التسجيل أو الطلب: الاسم والبريد الإلكتروني والعنوان. عند إضافة إعلان: بيانات الإعلان وصوره والمدينة، ورقم الهاتف إذا اخترت التواصل من خلاله، وتظهر هذه البيانات للزوار بعد نشر الإعلان.',
        'لماذا نستخدمها'           => 'نستخدم الاسم والبريد والعنوان لإدارة حسابك وتنفيذ طلبك وتوصيله فقط، ونستخدم بيانات الإعلان لعرضه وتمكين المهتمين من التواصل معك.',
        'لا نبيع بياناتك'          => 'نتعهد بعدم بيع بياناتك الشخصية أو تأجيرها لأي طرف ثالث.',
        'الدفع'                    => 'تُدخل بيانات بطاقة الاختبار في نموذج Stripe مباشرة، ولا نخزّن أرقام البطاقات في المتجر. لا تُدخل بيانات بطاقة حقيقية.',
        'ملفات الارتباط والتحليلات والمحادثة' => 'نستخدم ملفات ارتباط ضرورية للسلة وتسجيل الدخول. وقد نستخدم Google Analytics لقياس الزيارات وTidio لتشغيل المحادثة؛ وتعالج هاتان الخدمتان بيانات تقنية مثل نوع المتصفح والصفحات التي زرتها، كما يعالج Tidio ما تكتبه في المحادثة.',
        'الرسائل التسويقية'        => 'لا نرسل رسائل تسويقية دون موافقتك المسبقة.',
        'حماية البيانات'           => 'يُشفَّر الاتصال بالمتجر عبر HTTPS، ويقتصر الوصول إلى البيانات على إدارة المتجر.',
        'حقوقك'                    => 'يمكنك طلب الاطلاع على بياناتك أو تصحيحها أو حذفها بالتواصل مع إدارة المتجر عبر نافذة المحادثة في الموقع.',
    );
    $html = '';
    foreach ( $sections as $heading => $text ) {
        if ( '' !== $heading ) {
            $html .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $heading ) . "</h2>\n<!-- /wp:heading -->\n";
        }
        $html .= "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n";
    }
    return $html;
}

/** Publish the policy once. A page that is already published is left to its editor. */
function sqm_create_privacy_page() {
    $id = (int) get_option( 'wp_page_for_privacy_policy' );
    if ( $id && 'publish' === get_post_status( $id ) ) {
        return 0;
    }
    $page = array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_title'   => 'سياسة الخصوصية',
        'post_name'    => 'privacy-policy',
        'post_content' => sqm_privacy_content(),
    );
    if ( $id && 'draft' === get_post_status( $id ) ) {
        $page['ID'] = $id;
    }
    $id = isset( $page['ID'] ) ? wp_update_post( $page, true ) : wp_insert_post( $page, true );
    if ( is_wp_error( $id ) ) {
        return 0;
    }
    update_option( 'wp_page_for_privacy_policy', $id );
    return $id;
}

/** Accept either the bare identifier or the whole snippet the service gives. */
function sqm_sanitize_settings( $input ) {
    $input = is_array( $input ) ? $input : array();
    $ga    = isset( $input['ga4'] ) && is_string( $input['ga4'] ) ? $input['ga4'] : '';
    $tidio = isset( $input['tidio'] ) && is_string( $input['tidio'] ) ? $input['tidio'] : '';
    $clean = array(
        'ga4'   => preg_match( '/\bG-[A-Z0-9]{6,14}\b/', $ga, $m ) ? $m[0] : '',
        'tidio' => preg_match( '/(?<![a-z0-9])[a-z0-9]{32}(?![a-z0-9])/', $tidio, $m ) ? $m[0] : '',
    );
    if ( ( '' !== trim( $ga ) && ! $clean['ga4'] ) || ( '' !== trim( $tidio ) && ! $clean['tidio'] ) ) {
        add_settings_error( SQM_OPTION, 'sqm_invalid', 'لم يُحفظ معرّف غير صالح. تأكد من نسخه كاملًا.' );
    }
    return $clean;
}

function sqm_setting( $key ) {
    $settings = (array) get_option( SQM_OPTION, array() );
    return isset( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
}

add_action( 'admin_init', function () {
    register_setting( SQM_OPTION, SQM_OPTION, array( 'sanitize_callback' => 'sqm_sanitize_settings' ) );
} );

add_action( 'wp_head', function () {
    $id = sqm_setting( 'ga4' );
    if ( ! $id ) {
        return;
    }
    // The order-received URL carries the order key; do not send it to Google.
    $config = function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) )
        ? '{page_location: location.origin + location.pathname}'
        : '{}';
    ?>
<script async src="<?php echo esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . $id ); ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',<?php echo wp_json_encode( $id ); ?>,<?php echo $config; // phpcs:ignore -- fixed literals above. ?>);</script>
    <?php
}, 5 );

/** Completed orders are the numerator of the conversion-rate KPI. No customer data is sent. */
add_action( 'woocommerce_thankyou', function ( $order_id ) {
    $order = sqm_setting( 'ga4' ) ? wc_get_order( $order_id ) : false;
    if ( ! $order || ! $order->is_paid() ) {
        return;
    }
    $event = array(
        'transaction_id' => (string) $order->get_id(),
        'value'          => (float) $order->get_total(),
        'currency'       => $order->get_currency(),
    );
    echo '<script>gtag("event","purchase",' . wp_json_encode( $event ) . ');</script>';
} );

add_action( 'wp_footer', function () {
    $privacy = get_privacy_policy_url();
    if ( $privacy ) {
        echo '<div dir="rtl" style="background:#0f2d3d;text-align:center;padding:0 20px 18px"><a href="' . esc_url( $privacy ) . '" style="color:#d6e4eb;font-size:.91rem">سياسة الخصوصية</a></div>';
    }
    $key = sqm_setting( 'tidio' );
    if ( $key ) {
        echo '<script src="' . esc_url( 'https://code.tidio.co/' . $key . '.js' ) . '" async></script>';
    }
}, 5 );

add_action( 'admin_menu', function () {
    add_menu_page( 'تسويق سوق قريب', 'تسويق سوق قريب', 'manage_options', 'souq-marketing', 'sqm_render_page', 'dashicons-megaphone', 57 );
} );

add_action( 'admin_post_sqm_run', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'غير مصرح.', '', array( 'response' => 403 ) );
    }
    check_admin_referer( 'sqm_run' );
    $task = isset( $_POST['task'] ) ? sanitize_key( $_POST['task'] ) : '';
    $done = 'none';
    if ( 'seo' === $task ) {
        $done = ! defined( 'WPSEO_VERSION' ) ? 'noyoast' : ( sqm_apply_seo() ? 'seo' : 'none' );
    } elseif ( 'privacy' === $task ) {
        $done = sqm_create_privacy_page() ? 'privacy' : 'none';
    }
    wp_safe_redirect( admin_url( 'admin.php?page=souq-marketing&sqm=' . $done ) );
    exit;
} );

function sqm_render_button( $task, $label ) {
    echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="sqm_run"><input type="hidden" name="task" value="' . esc_attr( $task ) . '">';
    wp_nonce_field( 'sqm_run' );
    submit_button( $label, 'primary', 'sqm_' . $task, false );
    echo '</form>';
}

function sqm_render_page() {
    $messages = array(
        'seo'     => array( 'success', 'تم تطبيق SEO على المنتجات.' ),
        'privacy' => array( 'success', 'نُشرت صفحة سياسة الخصوصية وأُضيف رابطها في التذييل.' ),
        'none'    => array( 'info', 'لا يوجد ما يحتاج إلى تغيير.' ),
        'noyoast' => array( 'error', 'ثبّت إضافة Yoast SEO وفعّلها أولًا.' ),
    );
    $key     = isset( $_GET['sqm'] ) ? sanitize_key( $_GET['sqm'] ) : '';
    $privacy = get_privacy_policy_url();
    echo '<div class="wrap"><h1>تسويق وعمليات سوق قريب</h1>';
    settings_errors();
    if ( isset( $messages[ $key ] ) ) {
        printf( '<div class="notice notice-%s"><p>%s</p></div>', esc_attr( $messages[ $key ][0] ), esc_html( $messages[ $key ][1] ) );
    }
    if ( ! get_option( 'blog_public' ) ) {
        echo '<div class="notice notice-warning"><p>الموقع يمنع محركات البحث من فهرسته (noindex). لتستفيد من SEO ألغِ الخيار من <a href="' . esc_url( admin_url( 'options-reading.php' ) ) . '">الإعدادات ← قراءة</a>.</p></div>';
    }

    echo '<h2>1. تحسين محركات البحث (SEO)</h2><table class="widefat striped"><thead><tr><th>المنتج</th><th>الكلمة المفتاحية</th><th>SEO Title</th><th>Meta Description</th><th>Alt Text</th></tr></thead><tbody>';
    foreach ( array_keys( sqm_seo_copy() ) as $slug ) {
        $post = sqm_product_by_slug( $slug );
        if ( ! $post ) {
            echo '<tr><td>' . esc_html( $slug ) . '</td><td colspan="4">المنتج غير موجود أو غير منشور</td></tr>';
            continue;
        }
        $image = get_post_thumbnail_id( $post );
        echo '<tr><td><a href="' . esc_url( (string) get_edit_post_link( $post->ID ) ) . '">' . esc_html( $post->post_title ) . '</a></td>';
        foreach ( array( 'focuskw', 'title', 'metadesc' ) as $field ) {
            echo '<td>' . esc_html( get_post_meta( $post->ID, '_yoast_wpseo_' . $field, true ) ?: '—' ) . '</td>';
        }
        echo '<td>' . esc_html( ( $image ? get_post_meta( $image, '_wp_attachment_image_alt', true ) : '' ) ?: '—' ) . '</td></tr>';
    }
    echo '</tbody></table><p>تُعبّأ الحقول الفارغة فقط؛ لن يتغير أي نص كتبته بنفسك.</p>';
    sqm_render_button( 'seo', 'تطبيق SEO على المنتجات' );

    echo '<h2>2. التحليلات والمحادثة</h2><form method="post" action="options.php">';
    settings_fields( SQM_OPTION );
    echo '<table class="form-table"><tr><th><label for="sqm-ga4">Google Analytics 4 — Measurement ID</label></th><td><input id="sqm-ga4" class="regular-text" dir="ltr" name="' . esc_attr( SQM_OPTION ) . '[ga4]" value="' . esc_attr( sqm_setting( 'ga4' ) ) . '" placeholder="G-XXXXXXXXXX"></td></tr>';
    echo '<tr><th><label for="sqm-tidio">Tidio — الكود أو Public Key</label></th><td><input id="sqm-tidio" class="regular-text" dir="ltr" name="' . esc_attr( SQM_OPTION ) . '[tidio]" value="' . esc_attr( sqm_setting( 'tidio' ) ) . '" placeholder="//code.tidio.co/....js"></td></tr></table>';
    submit_button( 'حفظ' );
    echo '</form><h2>3. سياسة الخصوصية</h2>';
    if ( $privacy ) {
        echo '<p>منشورة: <a href="' . esc_url( $privacy ) . '">' . esc_html( urldecode( $privacy ) ) . '</a></p>';
    } else {
        sqm_render_button( 'privacy', 'إنشاء صفحة سياسة الخصوصية ونشرها' );
    }
    echo '</div>';
}
