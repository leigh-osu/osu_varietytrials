<?php

namespace Drupal\osu_varietytrials\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * The footer logo (D7 custom block "Logo for variety trial reports database").
 *
 * @Block(
 *   id = "osu_varietytrials_logo",
 *   admin_label = @Translation("Variety Trials logo"),
 *   category = @Translation("Variety Trials")
 * )
 */
class LogoBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $path = \Drupal::service('extension.list.module')->getPath('osu_varietytrials');
    return [
      '#theme' => 'varietytrials_logo',
      '#src' => \Drupal::service('file_url_generator')->generateString($path . '/images/vtlogo-250.png'),
    ];
  }

}
