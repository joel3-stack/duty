<?php

/**
 * Gestion des dates.
 *
 * @category UPJV
 * @package  UPJV
 * @author   Joël Biamoko <joel@example.com>
 * @license  https://opensource.org/license/mit MIT License
 * @link     https://github.com/joel3-stack/duty
 * @since    PHP 8.2
 */

/**
 * Classe permettant de manipuler les dates.
 *
 * @category UPJV
 * @package  UPJV
 * @author   Joël Biamoko <joel@example.com>
 * @license  https://opensource.org/license/mit MIT License
 * @link     https://github.com/joel3-stack/duty
 */
namespace UPJV;

/**
 * Classe permettant de manipuler les dates.
 *
 * @category UPJV
 * @package  UPJV
 * @author   Joël Biamoko <joel@example.com>
 * @license  https://opensource.org/license/mit MIT License
 * @link     https://github.com/joel3-stack/duty
 */
class MesDates
{
    /**
     * Retourne la date de demain au format JSON.
     *
     * @return string
     */
    public function demain(): string
    {
        $date = new \DateTime('tomorrow');

        return (string) json_encode(
            [
                'demain' => $date->format('d-m-Y'),
            ]
        );
    }
}
