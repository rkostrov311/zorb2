<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div id="quiz-v2-container" class="zorb-v2-wrapper">
    <form id="quiz-form-v2">
        <input type="text" id="name" placeholder="Name" required>
        <input type="email" id="email" placeholder="Email" required>
        <input type="tel" id="phone" placeholder="Phone" required>

        <div class="calc_square">
            <h4 class="quiz-activity-title">Zorb Activity</h4>
            <div id="total_price_val">0.00</div>
        </div>

        <button type="button" id="calc-submit-v2" class="btn-submit">
            <?php echo ($current_lang == 'ru' ? 'Забронировать' : 'Book Now'); ?>
        </button>
    </form>
</div>
