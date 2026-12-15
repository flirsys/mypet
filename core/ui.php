<?php
namespace core;

class UI {
  /**
   * Header tape / page title
   */
  public static function title(string $text, string $theme = 'lgreen', string $extraClass = ''): string {
    return '<div class="ttl ' . htmlspecialchars($theme) . ' mrg_ttl mt10 ' . htmlspecialchars($extraClass) . '">
      <div class="tr">
        <div class="tc">' . $text . '</div>
      </div>
    </div>';
  }

  /**
   * Classic ornate container box (.msg .mrg_msg1)
   */
  public static function card(string $content, string $colorClass = 'c_brown4', string $extraClass = ''): string {
    return '<div class="msg mrg_msg1 mt10 ' . htmlspecialchars($colorClass) . ' ' . htmlspecialchars($extraClass) . '">
      <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4">
                ' . $content . '
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>';
  }

  /**
   * Compact card with margin-top 5px
   */
  public static function cardSm(string $content, string $colorClass = 'c_brown4', string $extraClass = ''): string {
    return '<div class="msg mrg_msg1 mt5 ' . htmlspecialchars($colorClass) . ' ' . htmlspecialchars($extraClass) . '">
      <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4">
                ' . $content . '
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>';
  }

  /**
   * Menu button container (.marea)
   */
  public static function menuArea(array $buttons, string $extraClass = ''): string {
    $html = '<div class="marea mt10 ' . htmlspecialchars($extraClass) . '">
      <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4">';
    foreach ($buttons as $btn) {
      $html .= $btn;
    }
    $html .= '      </div>
            </div>
          </div>
        </div>
      </div>
    </div>';
    return $html;
  }

  /**
   * Single menu button
   */
  public static function menuBtn(string $href, string $title, string $iconClass = '', string $color = '', ?string $badge = null): string {
    $colorClass = $color ? ' ' . htmlspecialchars($color) : '';
    $iconSpan = $iconClass ? ' ' . htmlspecialchars($iconClass) : '';
    $badgeHtml = $badge !== null ? $badge : '';
    return '<div class="mbtn' . $colorClass . '">
      <div class="mb_r">
        <div class="mb_c">
          <a href="' . htmlspecialchars($href) . '" class="mb_ttl' . $iconSpan . '">
            ' . $title . $badgeHtml . '
          </a>
        </div>
      </div>
    </div>';
  }

  /**
   * Alert / Notice box
   */
  public static function alert(string $text, string $type = 'success'): string {
    $class = ($type === 'error' || $type === 'danger') ? 'warning' : 'succes';
    return self::card('<div class="' . $class . ' cntr font_14 p5">' . $text . '</div>');
  }

  /**
   * Standard Big Button
   */
  public static function button(string $text, string $href = '', string $type = 'submit', string $style = 'bbtn'): string {
    if ($href) {
      return '<a href="' . htmlspecialchars($href) . '" class="' . htmlspecialchars($style) . ' mt7 mb5">
        <span class="br">
          <span class="bc">' . htmlspecialchars($text) . '</span>
        </span>
      </a>';
    }
    return '<div class="cntr">
      <div class="bbtn_sm">
        <div class="br">
          <input type="' . htmlspecialchars($type) . '" value="' . htmlspecialchars($text) . '">
        </div>
      </div>
    </div>';
  }
}
