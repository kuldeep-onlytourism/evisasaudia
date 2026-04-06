<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'visa_saudi_application_thankyou_shortcode' ) ) :
    function visa_saudi_application_thankyou_shortcode() {
        $application_number = '';
        if ( isset( $_GET['application_number'] ) ) {
            $application_number = sanitize_text_field( wp_unslash( $_GET['application_number'] ) );
            $application_number = preg_replace( '/[^A-Za-z0-9\-_]/', '', $application_number );
        }

        $total_amount = '';
        if ( isset( $_GET['total'] ) ) {
            $total_amount = sanitize_text_field( wp_unslash( $_GET['total'] ) );
            $total_amount = html_entity_decode( $total_amount, ENT_QUOTES, 'UTF-8' );
            $total_amount = preg_replace( '/[^0-9\.\,\$\-\sA-Za-z]/', '', $total_amount );
            $total_amount = trim( preg_replace( '/\s+/', ' ', $total_amount ) );
        }

        $has_valid_application_number = ! empty( $application_number );
        $has_valid_total = ! empty( $total_amount ) && (bool) preg_match( '/\d/', $total_amount );
        $is_valid_request = $has_valid_application_number && $has_valid_total;

        if ( ! $is_valid_request ) {
            $home_url = home_url( '/' );
            ob_start();
            ?>
            <meta http-equiv="refresh" content="3;url=<?php echo esc_url( $home_url ); ?>">
            <div class="visa-thankyou-wrap">
                <p class="visa-thankyou-title">Invalid application</p>
                <p class="visa-thankyou-desc">You will be redirected to the home page in 3 seconds.</p>
            </div>
            <script>
            window.setTimeout(function () {
                window.location.assign(<?php echo wp_json_encode( $home_url ); ?>);
            }, 3000);
            </script>
            <?php
            return ob_get_clean();
        }

        $application_display = $application_number;
        $copy_text = $application_number ? '#' . $application_number : '';
        $home_url = home_url( '/' );
        $add_application_url = home_url( '/#visa-form' );

        ob_start();
        ?>
        <div class="visa-thankyou-wrap">
            <p class="visa-thankyou-title">Thank you for submitting your visa application with us</p>
            <p class="visa-thankyou-meta">
                Application id:
                <strong class="visa-thankyou-app-id">#<?php echo esc_html( $application_display ); ?></strong>
                <button
                    type="button"
                    class="visa-copy-app-id"
                    data-copy-text="<?php echo esc_attr( $copy_text ); ?>"
                    <?php disabled( empty( $copy_text ) ); ?>
                    aria-label="Copy application id"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M16 1H6C4.9 1 4 1.9 4 3V14H6V3H16V1ZM19 5H10C8.9 5 8 5.9 8 7V21C8 22.1 8.9 23 10 23H19C20.1 23 21 22.1 21 21V7C21 5.9 20.1 5 19 5ZM19 21H10V7H19V21Z"></path>
                    </svg>
                </button>
                <span class="visa-copy-status" aria-live="polite"></span>
            </p>
            <p class="visa-thankyou-processing">Your Application is <strong>being processed...</strong></p>
            <p class="visa-thankyou-desc">Our support team will review your Application, and if any issues are found with your documents, they will contact you. Please ensure you are reachable by email or WhatsApp.</p>
            <div class="visa-thankyou-actions">
                <a class="visa-thankyou-btn visa-thankyou-btn-home" href="<?php echo esc_url( $home_url ); ?>">Home</a>
                <a class="visa-thankyou-btn visa-thankyou-btn-apply" href="<?php echo esc_url( $add_application_url ); ?>">Add application</a>
            </div>
        </div>
        <script>
        (function () {
            function copyText(text) {
                if (!text) return Promise.resolve(false);
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    return navigator.clipboard.writeText(text).then(function () { return true; }).catch(function () { return false; });
                }
                var temp = document.createElement("textarea");
                temp.value = text;
                temp.setAttribute("readonly", "");
                temp.style.position = "absolute";
                temp.style.left = "-9999px";
                document.body.appendChild(temp);
                temp.select();
                var copied = false;
                try {
                    copied = document.execCommand("copy");
                } catch (e) {
                    copied = false;
                }
                document.body.removeChild(temp);
                return Promise.resolve(copied);
            }

            document.addEventListener("click", function (event) {
                var button = event.target.closest(".visa-copy-app-id");
                if (!button) return;
                var wrapper = button.closest(".visa-thankyou-meta");
                if (!wrapper) return;
                var status = wrapper.querySelector(".visa-copy-status");
                var copyValue = button.getAttribute("data-copy-text") || "";

                copyText(copyValue).then(function (ok) {
                    if (!status) return;
                    status.textContent = ok ? "Copied" : "Unable to copy";
                    window.setTimeout(function () {
                        status.textContent = "";
                    }, 1800);
                });
            });
        })();
        </script>
        <?php
        return ob_get_clean();
    }
endif;
add_shortcode( 'visa_application_thankyou', 'visa_saudi_application_thankyou_shortcode' );
