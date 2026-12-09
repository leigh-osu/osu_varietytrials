<?php

namespace Drupal\osu_varietytrials\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * The site footer text (D7 custom block "Footer").
 *
 * @Block(
 *   id = "osu_varietytrials_footer",
 *   admin_label = @Translation("Variety Trials footer"),
 *   category = @Translation("Variety Trials")
 * )
 */
class FooterBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    return [
      '#theme' => 'varietytrials_footer',
    ];
  }

}
