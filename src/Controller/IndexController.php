<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Frontend\Tags\Controller;

use Ge;
use Ge\Http\Response;
use Ge\Mvc\Controller\Controller;

/**
 * Контроллер вывода материалов сайта по указанной метки.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Frontend\Tags\Controller
 * @since 1.0
 */
class IndexController extends Controller
{
    /**
     * Действие "index" выводит материалы сайта по указанной метки.
     * 
     * @return Response|string
     */
    public function indexAction(): Response|string
    {
        /** @var string $slug Метка материала */
        $slug = Ge::$app->router->get('slug', '');
        // если метка не указан явно
        if (empty($slug)) {
            return $this->render('pages/404');
        }

        
        /** @var \Ge\Tagger\Tag|null $tag */
        $tag = Ge::$app->tagger->getTagBySlug($slug);
        if ($tag === null || !$tag->isVisible()) {
            return $this->render('pages/404');
        }
        Ge::tempPut('tag', $tag);
        return $this->render('pages/tags-list', ['tag' => $tag]);
    }
}
