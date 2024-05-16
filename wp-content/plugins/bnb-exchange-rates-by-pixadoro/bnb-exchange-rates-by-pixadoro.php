<?php
/**
 * Plugin Name: BNB Exchange Rates by Pixadoro
 * Description: Fetches exchange rates from BNB, saves them as an XML file, and displays them via a shortcode.
 * Version: 1.0
 * Author: Pixadoro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Fetch the XML data from BNB and save it as a file.
 */
function pixadoro_fetch_and_save_exchange_rates() {
    $url = 'https://bnb.bg/Statistics/StExternalSector/StExchangeRates/StERForeignCurrencies/index.htm?download=xml&search=&lang=BG';
    $response = wp_remote_get( $url );

    if ( is_wp_error( $response ) ) {
        return false;
    }

    $body = wp_remote_retrieve_body( $response );
    $upload_dir = wp_upload_dir();
    $file_path = $upload_dir['basedir'] . '/bnb_exchange_rates.xml';

    // Save the XML data to a file in the WordPress uploads directory.
    file_put_contents( $file_path, $body );
}

/**
 * Shortcode function to display exchange rates.
 * 
 * @return string HTML content to display.
 */
function pixadoro_exchange_rates_shortcode() {
    $upload_dir = wp_upload_dir();
    $file_path = $upload_dir['basedir'] . '/bnb_exchange_rates.xml';

    if ( ! file_exists( $file_path ) ) {
        return 'Exchange rates file not found. Please ensure the data has been fetched and saved.';
    }

    $xml_string = file_get_contents( $file_path );
    $xml = simplexml_load_string( $xml_string );

    if ( ! $xml ) {
        return 'Unable to load exchange rates data.';
    }

    // Adjust the output generation to match the provided XML structure.
    $output = '<table id="bnb-exchange-rates"><tbody>';

    foreach ( $xml->ROW as $entry ) {
        $name = $entry->NAME_; // Currency Name
        $code = $entry->CODE; // Currency Code
        $ratio = $entry->RATIO; // For Unit of Currency
        $rate = $entry->RATE; // Rate in BGN
        $reverseRate = $entry->REVERSERATE; // Reverse Rate
        $date = $entry->CURR_DATE; // Date

        $output .= "<tr><td>{$name}</td><td>{$code}</td><td>{$ratio}</td><td>{$rate}</td><td>{$reverseRate}</td><td>{$date}</td></tr>";
    }

    $output .= '</tbody></table>';

    return $output;
}

// Use WordPress hooks to fetch and save the data periodically.
// wp_schedule_event(time(), 'daily', 'pixadoro_fetch_exchange_rates_daily');
add_shortcode( 'pixadoro_exchange_rates', 'pixadoro_exchange_rates_shortcode' );

function pixadoro_currency_converter_shortcode() {
    ob_start();
    ?>
    <div id="calculator" class="home-markets-box home-calculator-box rates-expand-content">
        <h2><a href="/calculator/">Валутен калкулатор</a></h2>
        <div class="calculator-container">

            <!-- Calculator Currency From -->
            <div class="calculator-currency">
                <div class="currency-item">
                    <label for="currency_from" class="col-lg-2 control-label">От валута:</label>
                    <select name="currency_from" id="currency_from">
                        <option value=""></option>
                        <!-- Populate with currency options -->
                    </select>
                </div>
                <div class="currency-item">
                    <label for="currency_to" class="col-lg-2 control-label">Към валута:</label>
                    <select name="currency_to" id="currency_to">
                        <option value=""></option>
                        <!-- Populate with currency options -->
                    </select>
                </div>
            </div>
            <!-- Calculator Quantity -->
            <div class="calculator-quantity">
                <label for="quantity" class="col-lg-2 control-label">Количество:</label>
                <input type="text" name="quantity" id="quantity">
            </div>
            <!-- Calculator Result -->
            <div class="calculator-result">
                <button type="button" name="convert" id="convert">Конвертирай</button>
                <div class="result">Крайна сума:<br> <span id="calculator_result"></span></div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
 
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('convert').addEventListener('click', function () {
        var fromCurrency = document.getElementById('currency_from').value;
        var toCurrency = document.getElementById('currency_to').value;
        var amount = parseFloat(document.getElementById('quantity').value);
        var fromRate = values[fromCurrency] ? values[fromCurrency].rate : 0;
        var toRate = values[toCurrency] ? values[toCurrency].rate : 0;
        var result = 0;
        
        if (fromRate && toRate && amount) {
            result = (amount / fromRate) * toRate;
        }

        document.getElementById('calculator_result').innerText = result.toFixed(2);
    });
});

    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('pixadoro_currency_converter', 'pixadoro_currency_converter_shortcode');




/**
 * Optionally, to ensure the XML file is updated daily, you can uncomment
 * the wp_schedule_event call above and implement an activation hook
 * that registers the scheduled event.
 */

// Start Cron
// Add a custom interval of 10 seconds to the WP cron schedules
add_filter( 'cron_schedules', 'pixadoro_add_cron_interval' );
function pixadoro_add_cron_interval( $schedules ) {
    $schedules['every_four_hours'] = array(
        'interval' => 4 * HOUR_IN_SECONDS, // 4 hours
        'display'  => esc_html__( 'Every Four Hours' ) // Display name for the interval
    );
    return $schedules;
}

// Schedule an event to run every 10 seconds upon plugin activation
register_activation_hook(__FILE__, 'pixadoro_cron_bnb_activation');
function pixadoro_cron_bnb_activation() {
    if (!wp_next_scheduled('pixadoro_ten_seconds_event')) {
        wp_schedule_event(time(), 'every_four_hours', 'pixadoro_ten_seconds_event');
    }
}

// Hook the function to the custom event
add_action('pixadoro_ten_seconds_event', 'pixadoro_fetch_and_save_exchange_rates');

// Clear the scheduled event upon plugin deactivation
register_deactivation_hook(__FILE__, 'pixadoro_cron_bnb_deactivation');
function pixadoro_cron_bnb_deactivation() {
    $timestamp = wp_next_scheduled('pixadoro_ten_seconds_event');
    if ($timestamp) {
        wp_unschedule_event($timestamp, 'pixadoro_ten_seconds_event');
    }
}

// End Cron


// Add a new function for the admin menu
function pixadoro_add_admin_menu() {
    add_menu_page(
        __('BNB Exchange Rates', 'bnb-exchange-rates-by-pixadoro'), // Page title
        __('BNB Exchange Rates', 'bnb-exchange-rates-by-pixadoro'), // Menu title
        'manage_options', // Capability
        'bnb-exchange-rates-settings', // Menu slug
        'pixadoro_exchange_rates_settings_page', // Function to display the settings page
        'dashicons-admin-generic', // Icon URL
        6 // Position
    );
}
add_action('admin_menu', 'pixadoro_add_admin_menu');

// Display the settings page
function pixadoro_exchange_rates_settings_page() {
    ?>
    <div class="wrap">
        <h2><?php echo esc_html(get_admin_page_title()); ?></h2>
        <form action="options.php" method="post">
            <?php
            // Add security fields for the registered setting "pixadoro_settings"
            settings_fields('pixadoro_settings');
            // Output setting sections and their fields
            do_settings_sections('pixadoro_settings_section');
            // Output save settings button
            submit_button('Save Settings');
            ?>
        </form>
        <form method="post">
            <input type="submit" name="pixadoro_fetch_now" id="pixadoro_fetch_now" class="button button-primary" value="Fetch Now">
            <?php
            // Check if the button has been pressed AND also check the nonce
            if ( isset($_POST['pixadoro_fetch_now']) ) {
                pixadoro_fetch_and_save_exchange_rates(); // Trigger the fetch and save function
                echo '<div class="updated"><p>Exchange rates updated.</p></div>';
            }
            ?>
        </form>
    </div>
    <?php
}

// Register settings, sections, and fields
function pixadoro_register_settings() {
    // Register a new setting for "pixadoro" page
    register_setting('pixadoro_settings', 'pixadoro_settings_option');
    
    // Register a new section in the "pixadoro" page
    add_settings_section(
        'pixadoro_settings_section',
        __('Manual Fetch Settings', 'bnb-exchange-rates-by-pixadoro'),
        'pixadoro_settings_section_cb',
        'pixadoro_settings_section'
    );

    // Register a new field in the "section" section, inside the "pixadoro" page
    add_settings_field(
        'pixadoro_field_p', // As part of the plugin settings
        __('Manual Fetch', 'bnb-exchange-rates-by-pixadoro'), // Field title
        'pixadoro_field_p_cb', // Callback for field markup
        'pixadoro_settings_section', // Page to go on
        'pixadoro_settings_section' // Section to go in
    );
}
add_action('admin_init', 'pixadoro_register_settings');

function pixadoro_settings_section_cb() {
    echo '<p>'.__('Manually fetch the latest exchange rates.', 'bnb-exchange-rates-by-pixadoro').'</p>';
}

function pixadoro_field_p_cb() {
    // Field content
    echo '<p>'.__('Use the "Fetch Now" button below to manually update the exchange rates.', 'bnb-exchange-rates-by-pixadoro').'</p>';
}

