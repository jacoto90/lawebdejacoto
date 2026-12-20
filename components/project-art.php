<svg class="poster-art" viewBox="0 0 600 460" fill="none" stroke="currentColor" aria-hidden="true" focusable="false">
    <?php for ($step = 0; $step < 14; $step++): ?>
        <?php switch ($visual['class']):
            case 'vistazo': ?>
                <path d="M-120 325 C90 -340 315 820 720 60" transform="translate(0 <?= 19 * $step - 80 ?>)" stroke-width="11"/>
                <?php break;
            case 'moradell': ?>
                <ellipse cx="300" cy="252" rx="395" ry="115" transform="rotate(<?= $step * 13 ?> 300 252)" stroke-width="5"/>
                <?php break;
            case 'photography': ?>
                <circle cx="184" cy="276" r="<?= 76 + $step * 28 ?>" stroke-width="<?= 22 - $step ?>"/>
                <?php break;
            case 'commerce': ?>
                <path d="M-115 340 Q40 40 170 280 T425 250 T705 240" transform="translate(0 <?= $step * 31 - 180 ?>)" stroke-width="19"/>
                <?php break;
            case 'logistics': ?>
                <path d="M-50 470 H120 V345 H280 V220 H440 V95 H660" transform="translate(<?= $step * 36 - 230 ?> 0)" stroke-width="13"/>
                <?php break;
            case 'safety': ?>
                <path d="M300 250 L240 -180 H360 Z" transform="rotate(<?= $step * 360 / 14 ?> 300 250)" fill="currentColor"/>
                <?php break;
            default: ?>
                <rect x="34" y="46" width="532" height="390" rx="60" transform="rotate(<?= 7 * $step ?> 300 241)" stroke-width="4"/>
        <?php endswitch; ?>
    <?php endfor; ?>
</svg>
