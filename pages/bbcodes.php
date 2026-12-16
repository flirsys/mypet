<?php
  $myDemoId = max(1, (int)($core->user['id'] ?? 1));
  $backHref = '/forum';
  $ref = $_SERVER['HTTP_REFERER'] ?? '';
  if ($ref !== '') {
    $refPath = parse_url($ref, PHP_URL_PATH) ?: '';
    $refQuery = parse_url($ref, PHP_URL_QUERY);
    if ($refPath !== '' && $refPath[0] === '/' && $refPath !== '/bbcodes' && $refPath !== '/smiles') {
      $backHref = $refPath . ($refQuery ? '?' . $refQuery : '');
    }
  }
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">BB-коды</div>
  </div>
</div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="online_link0" href="/smiles">Смайлы</a>
    <img src="/view/img/ico16-separator.png" width="14" height="14" alt="">
    <a class="online_link1" href="/bbcodes">BB-коды</a>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
    BB-коды работают в темах и ответах на форуме, их можно свободно комбинировать между собой и со смайлами.
  </div></div></div></div></div>
</div>

<!-- TEXT FORMATTING -->
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5">
    <div class="bb_section_head">
      <img src="/view/image/icons/edit.png" width="16" height="16" alt="">
      <span>Оформление текста</span>
    </div>
    <div class="bb_list">
      <div class="bb_row">
        <code class="bb_code">[b]Жирный текст[/b]</code>
        <div class="bb_preview"><?=$core->bbcode('[b]Жирный текст[/b]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">[i]Курсивный текст[/i]</code>
        <div class="bb_preview"><?=$core->bbcode('[i]Курсивный текст[/i]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">[u]Подчёркнутый текст[/u]</code>
        <div class="bb_preview"><?=$core->bbcode('[u]Подчёркнутый текст[/u]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">[s]Зачёркнутый текст[/s]</code>
        <div class="bb_preview"><?=$core->bbcode('[s]Зачёркнутый текст[/s]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">Первая строка[br]Вторая строка</code>
        <div class="bb_preview"><?=$core->bbcode('Первая строка[br]Вторая строка')?></div>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- COLORS -->
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5">
    <div class="bb_section_head">
      <img src="/view/image/icons/glamour.png" width="16" height="16" alt="">
      <span>Цвета текста</span>
    </div>
    <div class="bb_list">
      <div class="bb_row">
        <code class="bb_code">[color=green]Зелёный текст[/color]</code>
        <div class="bb_preview"><?=$core->bbcode('[color=green]Зелёный текст[/color]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">[color=red]Красный текст[/color]</code>
        <div class="bb_preview"><?=$core->bbcode('[color=red]Красный текст[/color]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">[color=#b14700]Свой цвет в HEX[/color]</code>
        <div class="bb_preview"><?=$core->bbcode('[color=#b14700]Свой цвет в HEX[/color]')?></div>
      </div>
    </div>
    <div class="font_12 c_gray mt5">Популярные названия цветов:</div>
    <div class="bb_color_chips">
      <span class="bb_color_chip" style="color:green;">green</span>
      <span class="bb_color_chip" style="color:red;">red</span>
      <span class="bb_color_chip" style="color:blue;">blue</span>
      <span class="bb_color_chip" style="color:orange;">orange</span>
      <span class="bb_color_chip" style="color:purple;">purple</span>
      <span class="bb_color_chip" style="color:brown;">brown</span>
      <span class="bb_color_chip" style="color:gray;">gray</span>
    </div>
  </div></div></div></div></div>
</div>

<!-- QUOTES -->
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5">
    <div class="bb_section_head">
      <img src="/view/image/icons/talk_read.png" width="16" height="16" alt="">
      <span>Цитаты</span>
    </div>
    <div class="bb_list">
      <div class="bb_row">
        <code class="bb_code">[quote]Текст обычной цитаты[/quote]</code>
        <div class="bb_preview"><?=$core->bbcode('[quote]Текст обычной цитаты[/quote]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">[quote=Барсик]Увидимся на скачках![/quote]</code>
        <div class="bb_preview"><?=$core->bbcode('[quote=Барсик]Увидимся на скачках![/quote]')?></div>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- LINKS & MENTIONS -->
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5">
    <div class="bb_section_head">
      <img src="/view/image/icons/forward.png" width="16" height="16" alt="">
      <span>Ссылки и упоминания питомцев</span>
    </div>
    <div class="bb_list">
      <div class="bb_row">
        <code class="bb_code">[url=https://mpets.mobi]Открыть сайт[/url]</code>
        <div class="bb_preview"><?=$core->bbcode('[url=https://mpets.mobi]Открыть сайт[/url]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">[url]https://mpets.mobi[/url]</code>
        <div class="bb_preview"><?=$core->bbcode('[url]https://mpets.mobi[/url]')?></div>
      </div>
      <div class="bb_row">
        <code class="bb_code">Привет, @id<?=$myDemoId?>!</code>
        <div class="bb_preview"><?=$core->bbcode('Привет, @id' . $myDemoId . '!')?></div>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<!-- COMBO EXAMPLE -->
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5">
    <div class="bb_section_head">
      <img src="/view/image/icons/happy.png" width="16" height="16" alt="">
      <span>Пример комбинации</span>
    </div>
    <div class="bb_list">
      <div class="bb_row">
        <code class="bb_code">[b][color=#017801]Победа в марафоне![/color][/b] :cup:</code>
        <div class="bb_preview"><?=$core->bbcode('[b][color=#017801]Победа в марафоне![/color][/b] :cup:')?></div>
      </div>
    </div>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/smiles" class="mb_ttl happy"><span>Таблица смайлов</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="<?=\core\Security::escape($backHref)?>" class="mb_ttl back"><span>Назад</span></a></div></div></div>
  </div></div></div></div></div>
</div>
