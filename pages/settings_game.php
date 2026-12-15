<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Настройки игры</div></div></div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg no_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3 no_bg"><div class="wr_c4 no_bg">
    <div class="cntr">
      <div class="font_14 mt10 mb10">Настройте игру удобным для вас образом</div>
      <table class="setgame_table">
        <?php
          $rows = [
            'bottom_list'  => 'Нижнее меню в виде списка',
            'swap_acts'    => 'Кнопки действий менять местами',
            'club_invites' => 'Приглашения в Клубы',
            'show_online'  => 'Показывать значок онлайна',
          ];
          foreach ($rows as $k => $label):
            $isOn = !empty($curSettings[$k]);
        ?>
          <tr>
            <td><?=$label?></td>
            <td>
              <a href="/settings_game?toggle=<?=$k?>"><img class="sw_btn" src="/view/img/<?=$isOn ? 'sw_on.png' : 'sw_off.png'?>" alt="<?=$isOn ? 'Вкл' : 'Выкл'?>"></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 center p5" style="padding: 5px 10px 5px 10px;">
    Нижнее меню &ndash; это кнопки главная, питомец и клуб.<br>
    Кнопки действий &ndash; это кнопки покормить, поиграть и на выставку.
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/settings" class="mb_ttl back">Назад в настройки</a></div></div></div>
</div></div></div></div></div></div>
