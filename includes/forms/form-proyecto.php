<?php 
$rentas_repeater = get_field('selector_de_renta');
?>

<div class="wp-block-contact-form-7-contact-form-selector">
  <div role="form" class="wpcf7 wpcf7Floatante" id="wpcf7-f988-o1" lang="es-ES" dir="ltr">
      <div class="screen-reader-response">
          <p role="status" aria-live="polite" aria-atomic="true"></p>
          <ul></ul>
      </div>
      <form
          class="wpcf7-form formulario_cotizar formulario_cotizar_proyecto formulario-general"
          id="formulario_cotizar_proyecto"
          role="form"
          style="max-width: 400px;"
          method="post"
          name="formulario_cotizar_proyecto"
      >
          <div style="display: none;">
              <input type="hidden" name="_wpcf7" value="988">
              <?php 
                  $plugin_data = get_plugin_data( ABSPATH . 'wp-content/plugins/contact-form-7/wp-contact-form-7.php' );
                  echo '<input type="hidden" name="_wpcf7_version" value="'.$plugin_data['Version'].'">';
              ?>
              <input type="hidden" name="_wpcf7_locale" value="en_US">
              <input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f988-o1">
              <input type="hidden" name="_wpcf7_container_post" value="0">
              <input type="hidden" name="nombreProyecto" class="nombreProyecto">
              <input type="hidden" name="correosVentas" class="correosVentas" >
              <input type="hidden" name="logoProyecto" class="logoProyecto">
              <input type="hidden" name="urlProyecto" class="urlProyecto" value="<?php echo get_permalink();?>">

              <input type="hidden" name="nombreAsesor" class="nombreAsesor" value="<?php echo get_field('nombre_asesor'); ?>">
              <input type="hidden" name="cargoAsesor" class="cargoAsesor" value="<?php echo get_field('cargo_asesor'); ?>">
                            <input type="hidden" name="emailAsesor" class="emailAsesor" value="<?php echo get_field('email_asesor') ? get_field('email_asesor') : 'brickinmobiliaria2020@gmail.com'; ?>">
              <input type="hidden" name="telefonoAsesor" class="telefonoAsesor" value="<?php echo get_field('telefono_asesor'); ?>">
              <input type="hidden" name="direccionSalaVentas" class="direccionSalaVentas" value="<?php echo get_field('direccion_sala_de_ventas'); ?>">
              <input type="hidden" name="horarioAtencion" class="horarioAtencion" value="<?php echo get_field('horario_de_atencion'); ?>">

              <input type="hidden" name="fuenteSbj" class="fuenteSbj">
              <input type="hidden" name="medioSbj" class="medioSbj">
			  <input type="hidden" name="primerFuenteSbj" class="primerFuenteSbj">
              <input type="hidden" name="primerMedioSbj" class="primerMedioSbj">
          </div>
          <div class="form-row">
              <div class="form-group col-md-12 ">
                  <label class="label" for="inputNameCotizar">Nombre y apellido</label>
                  <input type="text" class="form-control" id="inputNameCotizar" name="inputNameCotizar" required>
              </div>
              <div class="form-group col-md-12">
                  <label class="label" for="inputEmailCotizar">Email</label>
                  <input type="email" class="form-control" id="inputEmailCotizar" name="inputEmailCotizar" required>
              </div>
          </div>
          <div class="form-row">
              <div class="form-group col-md-12 ">
                  <label class="label" for="inputRutCotizar">Rut</label>
                  <input type="text" class="form-control Rut" id="inputRutCotizar" name="inputRutCotizar">
              </div>
              <div class="form-group col-md-12">
                  <label class="label" for="inputTelefonoCotizar">Télefono</label>
                  <div class="input-group w-100">
                      <div class="input-group-prepend w-100">
                          <span class="input-group-text">+56</span>
                          <input type="text" class="form-control" id="inputTelefonoCotizar" name="inputTelefonoCotizar" required>
                      </div>
                  </div>
              </div>
              <!-- <div class="form-group w-100">
                  <label class="label" for="texAreaMensajeCotizar">Consulta</label>
                  <input class="form-control" id="texAreaMensajeCotizar" name="texAreaMensajeCotizar"></input>
              </div> -->
            <div class="form-group col-md-12 py-4">
                  <select class="form-control" id="selectRenta" name="selectRenta" required aria-label="¿Cuál es tu renta complementada estimada?">
                      <option value="" disabled selected>¿Cuál es tu renta complementada estimada?</option>
                        <?php if (!empty($rentas_repeater)): ?>
                        <?php foreach ($rentas_repeater as $renta): ?>
                            <option value="<?php echo esc_html($renta['item_de_renta']); ?>"><?php echo esc_html($renta['item_de_renta']); ?></option>
                        <?php endforeach; ?>
                        <?php else: ?>
                            <option value="$1.400.000 a $2.000.000">$1.400.000 a $2.000.000</option>
                            <option value="$2.000.000 a $2.500.000">$2.000.000 a $2.500.000</option>
                            <option value="Más de $2.500.000">Más de $2.500.000</option>
                        <?php endif; ?>
                  </select>
              </div>
              <div class="form-group col-md-12 ">
                  <div class="custom-control custom-checkbox">
                      <input class="custom-control-input" type="checkbox"
                          name="inputCheckboxCotizar" checked>
                      <label class="custom-control-label" for="inputCheckboxCotizar">
                          <small>Quiero que Brick Inmobiliaria me contacte</small> 
                      </label>
                  </div>
              </div>
          </div>
          <div class="form-group w-100">
              <div class="text-center py-4">
                  <button  
                      class="g-recaptcha btn btn-primary px-5 al-btn al-btn--white boton_enviar" 
                      type="submit"
                      name="boton_enviarCotizar"
                      value="enviar"
                      id="botonEnviarCotizar" 
                      data-badge="inline"
                      disabled>
                      Cotizar
                  </button><br>
                  <span class="ajax-loader"></span>
              </div>
          </div>
      </form>
  </div>
</div>