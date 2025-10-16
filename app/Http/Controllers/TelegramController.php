<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class TelegramController extends Controller
{
    public function sendToTelegram(Request $request)
    {
        // Получаем данные из формы
        $message = "Новый клиент:\n" .
            "Имя: " . $request->input('name') . "\n" .
            "Email: " . $request->input('email') . "\n" .
            "Телефон: " . $request->input('phone');
            "Сообщение: " . $request->input('message');// и так далее для других полей формы

        $botToken = '8353628669:AAEIMZMWiXLVWCRR0JxKWb65J-7Hg6-h7F4'; // Ваш токен из @BotFather
        $chatId = '-4989345784'; // ID чата, в который нужно отправить сообщение

        $client = new Client();
        try {
            $client->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'form_params' => [
                    'chat_id' => $chatId,
                    'text' => $message,
                ],
            ]);

            return back()->with('success', 'Заявка успешно отправлена!');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка отправки заявки.');
        }
    }
}
