<?php

declare(strict_types=1);

namespace Drupal\varbase_media\Hook;

use Drupal\Core\Hook\Attribute\Hook;

// cspell:ignore wproofreader

/**
 * Adds library dependencies that Drupal core 11.5 needs to order assets.
 *
 * Core 11.5 orders JavaScript libraries by their declared dependencies only
 * (https://www.drupal.org/node/3473558). Remove each entry once its upstream
 * fix is released.
 */
class LibraryDependencyHooks {

  /**
   * Implements hook_library_info_alter().
   */
  #[Hook('library_info_alter')]
  public function libraryInfoAlter(array &$libraries, string $extension): void {
    $missing = [];
    switch ($extension) {
      // @todo Remove after https://git.drupalcode.org/project/ace_editor/-/work_items/3639604
      case 'ace_editor':
        foreach (array_keys($libraries) as $name) {
          if (str_starts_with($name, 'mode.') || str_starts_with($name, 'theme.')) {
            $missing[$name] = ['ace_editor/filter'];
          }
        }
        break;

      // @todo Remove after https://git.drupalcode.org/project/ckeditor_media_embed/-/work_items/3620369
      // @todo Remove after https://git.drupalcode.org/project/ckeditor_bidi/-/work_items/3596237
      case 'ckeditor_media_embed':
      case 'ckeditor_bidi':
        foreach ($libraries as $name => $library) {
          if (in_array('ckeditor5/ckeditor5', $library['dependencies'] ?? [], TRUE)) {
            $missing[$name] = ['core/ckeditor5'];
          }
        }
        break;

      // @todo Remove after https://www.drupal.org/project/ckeditor5_premium_features/issues/3646054
      case 'ckeditor5_premium_features':
        $missing = [
          'error-notifications' => ['core/ckeditor5'],
          'toolbar-adapter' => ['core/ckeditor5', 'core/drupalSettings'],
        ];
        break;

      case 'ckeditor5_premium_features_wproofreader':
        $missing = ['wproofreader' => ['core/ckeditor5']];
        break;

      // @todo Remove after https://www.drupal.org/project/ckeditor5_plugin_pack/issues/3645798
      case 'ckeditor5_plugin_pack':
        $missing = ['drupal_powered_by' => ['core/ckeditor5']];
        break;

      // @todo Remove after https://git.drupalcode.org/project/gin/-/work_items/3598645
      case 'gin':
        $missing = ['gin_description_toggle' => ['core/drupal']];
        break;
    }

    foreach ($missing as $name => $dependencies) {
      if (!isset($libraries[$name])) {
        continue;
      }
      foreach ($dependencies as $dependency) {
        if (!in_array($dependency, $libraries[$name]['dependencies'] ?? [], TRUE)) {
          $libraries[$name]['dependencies'][] = $dependency;
        }
      }
    }
  }

}
