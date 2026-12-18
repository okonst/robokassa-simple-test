<?php
/**
*	Тестовая система Robokassa - routing
*/

require('vendor/autoload.php');
require('config.php');
require('Renderer.php');

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;
use Controllers\Robokassa;

// Обработчик ошибок Whoops (https://github.com/filp/whoops)
$whoops = new \Whoops\Run;
$whoops->prependHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();

// Робокасса контроллер
$robokassa = new Robokassa;

// Slim App
$app = AppFactory::create();


/* ROUTES
----------------------------------------------------*/

// Главная страница
/*$router->respond('GET', '/', function ($request, $response, $service) use($robokassa) {
	// view главной страницы
    $service->render('view.php', ['table' => $robokassa->getTable()]);
});*/
$app->get('/', function (Request $request, Response $response, $args) use($robokassa) {
    $view = new Renderer('view.php');
    $response->getBody()->write($view->render(['table' => $robokassa->getTable()]));
    return $response;
});

// Новый платеж
/*$router->respond(['GET', 'POST'], '/pay', function ($request, $response) use($robokassa){
	// сохраняем новый платеж
    $robokassa->newPayment($request->params());
    // редирект на страницу обработки платежа
    $response->redirect('/handle?InvId='.$request->param('InvId'));
});*/
$app->map(['GET', 'POST'], '/pay', function (Request $request, Response $response, $args) use($robokassa) {
    // Get all POST/GET parameters
	$params = (array) ($request->getMethod()=='POST' ? $request->getParsedBody() : $request->getQueryParams());
    // сохраняем новый платеж
    $robokassa->newPayment($params);
    // редирект на страницу обработки платежа
    //return $response->redirect('/handle?InvId='.$params['InvId']);
    return $response->withHeader('Location', '/handle?InvId='.$params['InvId'])->withStatus(302);
});

// Новый рекуррентный (повторный) платеж
/*$router->respond(['GET', 'POST'], '/recurring', function ($request, $response) use($robokassa) {
    // проверяем корректность платежа
    $valid = $robokassa->validateRecurringPayment($request->params());
	if($valid){
		$robokassa->newPayment($request->params());
		$response->body('Recurring payment initiated');
	}
});*/
$app->map(['GET', 'POST'], '/recurring', function (Request $request, Response $response, $args) use($robokassa) {
    // Get all POST/GET parameters
	//$params = (array)$request->getParsedBody();
	$params = (array) ($request->getMethod()=='POST' ? $request->getParsedBody() : $request->getQueryParams());
	// проверяем корректность платежа
	$valid = $robokassa->validateRecurringPayment($params);
	if($valid){
		$robokassa->newPayment($params);
		$response->getBody()->write('Recurring payment initiated');
	}
	return $response;
});

// Обработка платежа
/*$router->respond('GET', '/handle', function ($request, $response, $service) use($robokassa) {
	// находим платеж и создаем необходимые формы
	list($payment, $statusForm, $webhookForm) = $robokassa->handlePayment($request->param('InvId'));
    // view страницы обработки платежа
    $service->render('view.php', [
    	'table' => $robokassa->getTable(),
    	'payment' => $payment,
    	'statusForm' => $statusForm,
    	'webhookForm' => $webhookForm,
    ]);
});*/
$app->get('/handle', function (Request $request, Response $response, $args) use($robokassa) {
    // Get all GET parameters
	$params = (array) $request->getQueryParams();
	// находим платеж и создаем необходимые формы
	list($payment, $statusForm, $webhookForm) = $robokassa->handlePayment($params['InvId']);
	//var_dump($payment, $statusForm, $webhookForm);
    // view страницы обработки платежа
    $view = new Renderer('view.php');
    $response->getBody()->write($view->render([
    	'table' => $robokassa->getTable(),
    	'payment' => $payment,
    	'statusForm' => $statusForm,
    	'webhookForm' => $webhookForm,
    ]));
    return $response;
});

// Апдейт статуса платежа
/*$router->respond('GET', '/update', function ($request, $response) use($robokassa) {
	// апдейтим статус
	$robokassa->updatePaymentStatus($request->param('InvId'), $request->param('status'));
    // редирект на страницу обработки платежа
    $response->redirect('/handle?InvId='.$request->param('InvId'));
});*/
$app->get('/update', function (Request $request, Response $response, $args) use($robokassa) {
    // Get all POST parameters
	$params = (array) $request->getQueryParams();
	// апдейтим статус
	$robokassa->updatePaymentStatus($params['InvId'], $params['status']);
    // редирект на страницу обработки платежа
    //return $response->redirect('/handle?InvId='.$params['InvId']);
    return $response->withHeader('Location', '/handle?InvId='.$params['InvId'])->withStatus(302);
});

// Удаление платежа
/*$router->respond('GET', '/remove', function ($request, $response) use($robokassa) {
	// Удаляем платеж
	$robokassa->deletePayment($request->param('InvId'));
    // редирект на главную страницу
    $response->redirect('/');
});*/
$app->get('/remove', function (Request $request, Response $response, $args) use($robokassa) {
    // Get all POST parameters
	$params = (array) $request->getQueryParams();
	// Удаляем платеж
	$robokassa->deletePayment($params['InvId']);
    // редирект на главную страницу
    //return $response->redirect('/');
    return $response->withHeader('Location', '/')->withStatus(302);
});

// Запрос к вебсервису о состоянии платежа
/*$router->respond(['GET', 'POST'], '/service/OpState', function ($request, $response) use($robokassa) {
	// обрабатываем запрос
	$xml = $robokassa->handleServiceOpState($request->params());
	// отправляем xml ответ
	$response->header('Content-type', 'text/xml; charset=utf-8');
	$response->body($xml);
});*/
$app->map(['GET', 'POST'], '/service/OpState', function (Request $request, Response $response, $args) use($robokassa) {
    // Get all POST/GET parameters
	$params = (array) ($request->getMethod()=='POST' ? $request->getParsedBody() : $request->getQueryParams());

	// обрабатываем запрос
	$xml = $robokassa->handleServiceOpState($params);

	// отправляем xml ответ
	$response->getBody()->write($xml);
	return $response->withHeader('Content-type', 'application/xml; charset=utf-8');
});

// 404
/*$router->onHttpError(function ($code, $router) {
    if ($code == 404) $router->response()->body("Robokassa-Simple-Test: Page not found (error 404).<br/> Didn't you forget to direct your test domain to root folder?");
});*/


//$router->dispatch();
$app->run();

