<?php

namespace Drupal\osu_varietytrials_migrate\Plugin\migrate\source;

use Drupal\file\Plugin\migrate\source\d7\File;

/**
 * D7 files that a trial report references through field_report.
 *
 * @MigrateSource(
 *   id = "varietytrials_report_file",
 *   source_module = "file"
 * )
 */
class ReportFile extends File {

  /**
   * {@inheritdoc}
   */
  public function query() {
    $query = parent::query();
    $query->innerJoin('field_data_field_report', 'r', 'r.field_report_fid = f.fid');
    $query->innerJoin('node', 'n', 'n.nid = r.entity_id AND n.status = 1');
    $query->condition('r.entity_type', 'node');
    $query->distinct();
    return $query;
  }

}
