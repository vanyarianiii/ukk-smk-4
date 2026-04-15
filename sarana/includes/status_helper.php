<?php
/**
 * Status Helper for Aspirasi Status Dropdown
 * Defines options array and render function to avoid code duplication
 */

$status_options = [
    'Menunggu' => ['label' => 'Menunggu 0%', 'emoji' => '⏳', 'icon' => 'fas fa-clock'],
    'Proses'   => ['label' => 'Proses 50%',   'emoji' => '⚙️', 'icon' => 'fas fa-cogs'],
    'Selesai'  => ['label' => 'Selesai 100%',  'emoji' => '✅', 'icon' => 'fas fa-check']
];

/**
 * Render status dropdown select HTML
 * @param string $name Form field name
 * @param string|null $current_status Current selected value
 * @param string $class CSS classes
 * @param bool $use_emoji Use emoji labels (default true)
 * @param bool $with_icon Wrap in input-group with icon (default false)
 * @return string Complete select HTML
 */
function renderStatusSelect($name, $current_status = null, $class = 'form-select', $use_emoji = true, $with_icon = false) {
    global $status_options;
    
    $options_html = '';
    foreach ($status_options as $value => $data) {
        $label = $use_emoji ? $data['emoji'] . ' ' . $data['label'] : $data['label'];
        $selected = ($current_status === $value || (is_null($current_status) && $value === 'Menunggu')) ? 'selected' : '';
        $options_html .= "<option value=\"" . htmlspecialchars($value) . "\" $selected>" . htmlspecialchars($label) . "</option>\n";
    }
    
    $select = "<select name=\"" . htmlspecialchars($name) . "\" class=\"$class\">\n$options_html</select>";
    
    if ($with_icon) {
        return "<div class=\"input-group\"><span class=\"input-group-text bg-transparent text-neon-cyan\"><i class=\"fas fa-toggle-on\"></i></span>$select</div>";
    }
    
    return $select;
}
?>

