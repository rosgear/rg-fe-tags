<?php
/**
 * Модуль веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Frontend\Tags;

/**
 * Модуль вывода материалов сайта по указаной метки.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Frontend\Tags
 */
class Module extends \Ge\Mvc\Module\FrontendModule
{
    /**
     * {@inheritdoc}
     */
    public string $id = 'rg.fe.tags';

    /**
     * {@inheritdoc}
     */
    public function controllerMap(): array
    {
        return [
            'info' => 'Info',
            '*'    => 'IndexController'
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getThemePath(): string
    {
        return '';
    }

    /**
     * Возвращает маршрут модуля.
     * 
     * Маршрут модуля указывается в конфигурации установки модуля ".install.php" в 
     * параметре "route" или в свойстве класса.
     * 
     * @see Module::getInstalledParam()
     *
     * @return string
     */
    public function getRoute(): string
    {
        if (!isset($this->route)) {
            $this->route = $this->getInstalledParam('route', '');
        }
        return $this->route;
    }
}
