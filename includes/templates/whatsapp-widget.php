<?php
$bw_icons = array(
    'whatsapp' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51h-.57c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.086 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>',
    'persona'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"/><path d="M18.36 19.36C16.97 17.27 14.14 16 12 16C9.86 16 7.03 17.27 5.64 19.36C5.23 19.98 5.67 20.8 6.42 20.8H17.58C18.33 20.8 18.77 19.98 18.36 19.36Z"/><path d="M15.5 8.5C15.5 8.5 17 9.5 17 11.5"/><path d="M8.5 8.5C8.5 8.5 7 9.5 7 11.5"/></svg>',
    'telefono' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
    'bot'      => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect x="4" y="8" width="16" height="12" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/></svg>',
    'chat'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
);

// El select de ACF puede devolver el valor o un array value/label
$bw_icon = function ($icon, $default) use ($bw_icons) {
    $icon = is_array($icon) ? ($icon['value'] ?? '') : $icon;
    return $bw_icons[$icon] ?? $bw_icons[$default];
};

$bw_brisa_url = 'https://wa.me/' . get_field('whatsapp_general', 5) . '/?text=' . urlencode(get_field('texto_whatsapp_general', 5));
$bw_is_project = is_singular('proyectos');
$bw_fab_icon = '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51h-.57c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.086 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>';

$bw_asesores = array();
if ($bw_is_project) {
    $bw_datos = get_field('grupo_de_datos');
    // ponytail: soporta el repeater suelto o dentro de grupo_de_datos
    $bw_rows = get_field('asesores_whatsapp') ?: ($bw_datos['asesores_whatsapp'] ?? array());
    $bw_text = $bw_datos['texto_whatsapp_personalizado'] ?? '';

    foreach ((array) $bw_rows as $row) {
        $phone = preg_replace('/\D/', '', $row['telefono'] ?? '');
        if (!$phone) continue;
        $bw_asesores[] = array(
            'url'       => 'https://wa.me/' . $phone . '/?text=' . urlencode($bw_text),
            'phone'     => $phone,
            'icon'      => $bw_icon($row['icono'] ?? '', 'whatsapp'),
            'titulo'    => $row['titulo'] ?? '',
            'subtitulo' => $row['subtitulo'] ?? '',
        );
    }
    $bw_asesores = array_slice($bw_asesores, 0, 2);
}
?>
<style>
    .bw-widget{--bw-blue:#101c2d;--bw-green:#25D366;--bw-green-hover:#20bd5a;--bw-text:#1e293b;--bw-muted:#64748b;--bw-border:#e2e8f0;position:fixed;bottom:30px;right:30px;z-index:1000000;display:flex;flex-direction:column;align-items:flex-end;font-family:'Inter',system-ui,-apple-system,sans-serif}
    .bw-panel{position:absolute;bottom:85px;right:0;width:330px;background:#fff;border-radius:16px;border:1px solid var(--bw-border);box-shadow:0 10px 30px -5px rgba(16,28,45,.15),0 4px 10px -4px rgba(16,28,45,.1);overflow:hidden;opacity:0;visibility:hidden;transform:translateY(20px) scale(.96);transform-origin:bottom right;transition:opacity .3s ease,transform .3s cubic-bezier(.34,1.56,.64,1),visibility .3s;pointer-events:none}
    .bw-widget.open .bw-panel{opacity:1;visibility:visible;transform:none;pointer-events:auto}
    .bw-header{padding:20px 20px 16px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f1f5f9}
    .bw-header h3{margin:0;color:var(--bw-blue);font-size:16px;font-weight:700}
    .bw-close{background:none;border:0;padding:4px;cursor:pointer;color:var(--bw-muted);border-radius:50%;display:flex;transition:all .2s ease}
    .bw-close:hover{background:#f1f5f9;color:var(--bw-blue)}
    .bw-body{padding:16px 20px 24px;display:flex;flex-direction:column;gap:12px}
    .bw-card{border:1.5px solid var(--bw-border);border-radius:12px;padding:16px;display:flex;align-items:center;gap:16px;text-decoration:none!important;transition:all .25s ease}
    .bw-icon{width:46px;height:46px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:#f8fafc;color:var(--bw-blue);transition:all .25s ease}
    .bw-text{display:flex;flex-direction:column;gap:4px}
    .bw-title{font-size:15px;font-weight:700;color:var(--bw-text);transition:color .25s ease}
    .bw-subtitle{font-size:13px;color:var(--bw-muted)}
    .bw-card:hover{transform:translateY(-2px)}
    .bw-card--brisa:hover{border-color:var(--bw-blue);background:#f8fafc;box-shadow:0 4px 12px rgba(16,28,45,.08)}
    .bw-card--brisa:hover .bw-icon{background:var(--bw-blue);color:#fff}
    .bw-card--brisa:hover .bw-title{color:var(--bw-blue)}
    .bw-card--asesor:hover{border-color:var(--bw-green);background:#f6fdf9;box-shadow:0 4px 12px rgba(37,211,102,.1)}
    .bw-card--asesor:hover .bw-icon{background:var(--bw-green);color:#fff}
    .bw-card--asesor:hover .bw-title{color:#1b9e4a}
    .bw-fab{width:64px;height:64px;border-radius:50%;background:var(--bw-green);border:0;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 16px rgba(37,211,102,.4);transition:all .3s cubic-bezier(.175,.885,.32,1.275)}
    .bw-fab:hover{background:var(--bw-green-hover);transform:scale(1.05) translateY(-2px);box-shadow:0 8px 20px rgba(37,211,102,.5)}
    .bw-fab:focus{outline:none}
    .bw-fab svg{width:34px;height:34px;fill:#fff;transition:transform .3s ease}
    .bw-widget.open .bw-fab svg{transform:scale(.9) rotate(-10deg)}
    /* Botón de formulario del proyecto queda sobre el FAB */
    .contact-floating-container:not(.social-fixed-container){bottom:110px;right:30px}
    .contact-floating-container .contact-floating-list{margin:0!important}
    .contact-floating-container .contact-floating-form{width:64px;height:64px;margin:0}
    .contact-floating-container .contactFloatingForm{width:64px;height:64px;border-radius:50%;overflow:hidden;background:#3fa9f5;box-shadow:0 6px 16px rgba(63,169,245,.4);transition:all .3s cubic-bezier(.175,.885,.32,1.275)}
    .contact-floating-container .contactFloatingForm:hover{transform:scale(1.05) translateY(-2px);box-shadow:0 8px 20px rgba(63,169,245,.5)}
    /* el círculo del SVG no llega al borde del viewBox */
    .contact-floating-container .contactFloatingForm img{display:block;width:100%!important;height:100%!important;transform:scale(1.06)}
    /* Modal del formulario de contacto con el estilo del panel */
    .form-modal{border:1px solid #e2e8f0;border-radius:16px 16px 0 0;box-shadow:0 10px 30px -5px rgba(16,28,45,.15),0 4px 10px -4px rgba(16,28,45,.1);overflow:hidden}
    .form-modal .form-modal-header{border-bottom:1px solid #f1f5f9;padding-bottom:16px;margin-bottom:16px}
    .form-modal .form-modal-header h2{margin:0;color:#101c2d;font-size:18px;font-weight:700}
    .form-modal #formModalClose h2{font-size:28px;font-weight:400;line-height:1;color:#64748b;transition:color .2s ease}
    .form-modal #formModalClose:hover h2{color:#101c2d}
    @media (min-width:768px){
        .form-modal{border-radius:16px;right:30px;max-height:calc(100vh - 60px);overflow-y:auto}
        .form-modal.form-modal-open{bottom:30px}
    }
    @media (max-width:480px){
        .bw-widget{bottom:20px;right:20px}
        .bw-panel{width:calc(100vw - 40px);bottom:75px}
        .contact-floating-container:not(.social-fixed-container){bottom:100px;right:20px}
    }
</style>

<div class="bw-widget" id="bwWidget">
    <?php if ($bw_is_project) : ?>
    <div class="bw-panel" id="bwPanel">
        <div class="bw-header">
            <h3>¿Cómo prefieres continuar?</h3>
            <button type="button" class="bw-close" id="bwClose" aria-label="Cerrar panel">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="bw-body">
            <a class="bw-card bw-card--brisa whatsappButton" href="<?php echo esc_url($bw_brisa_url); ?>" target="_blank" rel="noopener" data-tipo="brisa" data-number="<?php echo esc_attr(get_field('whatsapp_general', 5)); ?>">
                <span class="bw-icon"><?php echo $bw_icon(get_field('icono_whatsapp', 5), 'persona'); ?></span>
                <span class="bw-text">
                    <span class="bw-title"><?php echo esc_html(get_field('titulo_whatsapp', 5) ?: 'Brisa ✨'); ?></span>
                    <span class="bw-subtitle"><?php echo esc_html(get_field('subtitulo_whatsapp', 5) ?: 'Respuesta inmediata 24/7'); ?></span>
                </span>
            </a>
            <?php foreach ($bw_asesores as $asesor) : ?>
            <a class="bw-card bw-card--asesor whatsappButton" href="<?php echo esc_url($asesor['url']); ?>" target="_blank" rel="noopener" data-tipo="asesor" data-number="<?php echo esc_attr($asesor['phone']); ?>">
                <span class="bw-icon"><?php echo $asesor['icon']; ?></span>
                <span class="bw-text">
                    <span class="bw-title"><?php echo esc_html($asesor['titulo']); ?></span>
                    <span class="bw-subtitle"><?php echo esc_html($asesor['subtitulo']); ?></span>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="button" class="bw-fab" id="bwFab" aria-label="Abrir opciones de contacto" aria-expanded="false" aria-controls="bwPanel">
        <?php echo $bw_fab_icon; ?>
    </button>
    <?php else : ?>
    <a class="bw-fab whatsappButton" href="<?php echo esc_url($bw_brisa_url); ?>" target="_blank" rel="noopener" aria-label="Contáctanos por WhatsApp" data-tipo="brisa" data-number="<?php echo esc_attr(get_field('whatsapp_general', 5)); ?>">
        <?php echo $bw_fab_icon; ?>
    </a>
    <?php endif; ?>
</div>
