<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewCheck1Request;
use App\Models\accordion1;
use App\Models\accordion2;
use App\Models\accordion3;
use App\Models\accordion4;
use App\Models\BoohUtchetTitle;
use App\Models\BoohUtchetText;
use App\Models\KadrUtchetTitle;
use App\Models\KadrUtchetText;
use App\Models\Company;
use App\Models\Consultacia;
use App\Models\Contact;
use App\Models\NastraivaemText;
use App\Models\NastraivaemTitle;
use App\Models\Personal;
use App\Models\PomogaemText;
use App\Models\PomogaemTitle;
use App\Models\PomogLicText;
use App\Models\PomogLicTitle;
use App\Models\PomogYourText;
use App\Models\PomogYourTitle;
use App\Models\PovashaemText;
use App\Models\PovashaemTitle;
use App\Models\Rekvizit;
use App\Models\Rukovodstvo;
use App\Models\Social;
use App\Models\Tarif;
use App\Models\TarifMagaz;
use App\Models\UslugiText;
use App\Models\UslugiTitle;
use App\Models\VostConslText;
use App\Models\VostConslTitle;
use App\Models\VostonavlivaemText;
use App\Models\VostUtchetText;
use App\Models\VostUtchetTitle;
use App\Models\Zvonok;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Models\VostonavlivaemTitle;

class MainController extends Controller
{
    public function layout () {
        $layout = new Contact();
        $social = new Social();
        return view('layout', ['layout' => $layout, 'social' => $social->all()]);
    }
    public function home1() {
        $contacts = new Contact();
        $social = new Social();
        return view('home', ['contacts'=> $contacts->all(), 'social' => $social->all()]);
    }

    public function tarif() {
        $tarifs = new TarifMagaz();
        $social = new Social();
        $contact = new Contact();
        return view('tarif', ['tarifs' => $tarifs->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function o_kompany() {
        $company = new Company();
        $social = new Social();
        $contact = new Contact();
        return view('o_kompany', ['company' => $company->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function partner() {
        $social = new Social();
        $contact = new Contact();
        return view('partner', ['social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function pomogaem() {
        $pomogaem = new PomogaemTitle();
        $contact = new Contact();
        $text = PomogaemText::where('pomogaem_title_id')->get();
        $social = new Social();
        return view('pomogaem', ['pomogaem' => $pomogaem->all(), 'text' => $text, 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function rekvizit() {
        $rekvizits = new Rekvizit();
        $contact = new Contact();
        $social = new Social();
        return view('rekvizit', ['rekvizits' => $rekvizits->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function vopros() {
        $reviews = new accordion1();
        $reviews2 = new accordion2();
        $reviews3 = new accordion3();
        $reviews4 = new accordion4();
        $social = new Social();
        $contact = new Contact();
        return view('vopros', ['reviews' => $reviews->all(), 'reviews2' => $reviews2->all(), 'reviews3' => $reviews3->all(), 'reviews4' => $reviews4->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function vostonavlivaem() {
        $vostonavlivaem = new VostonavlivaemTitle();
        $social = new Social();
        $contact = new Contact();
        $text = VostonavlivaemText::where('vostonavlivaem_title_id')->get();
        return view('vostonavlivaem', ['vostonavlivaem' => $vostonavlivaem->all(), 'text' => $text, 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function efectivnost() {
        $povashaem = new PovashaemTitle();
        $social = new Social();
        $contact = new Contact();
        $text = PovashaemText::where('povashaem_title_id')->get();
        return view('efectivnost', ['povashaem' => $povashaem->all(), 'text' => $text, 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function nastraivaem() {
        $nastraivaem = new NastraivaemTitle();
        $social = new Social();
        $contact = new Contact();
        $text = NastraivaemText::where('nastraivaem_title_id')->get();
        return view('nastraivaem',['nastraivaem' => $nastraivaem->all(), 'text' => $text, 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function rukovodstvo() {
        $rukovodstvo = new Rukovodstvo();
        $social = new Social();
        $contact = new Contact();
        return view('rukovodstvo', ['rukovodstvo' => $rukovodstvo->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function contact() {
        $contact = new Contact();
        $social = new Social();
        return view('contact', ['contacts' => $contact->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function podrobnie__booh_uslugi() {
        $social = new Social();
        $podrobnieTitle = new BoohUtchetTitle();
        $podrobnieText = new BoohUtchetText();
        $contact = new Contact();
        return view('podrobnie__booh_uslugi', ['podrobnieTitle' => $podrobnieTitle->all(), 'podrobnieText' => $podrobnieText->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function podrobnie__kadrovie() {
        $podrobnieTitle = new KadrUtchetTitle();
        $podrobnieText = new KadrUtchetText();
        $social = new Social();
        $contact = new Contact();
        return view('podrobnie__kadrovie', ['podrobnieTitle' => $podrobnieTitle->all(), 'podrobnieText' => $podrobnieText->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function podrobnie__vostonavlivaem() {
        $podrobnieTitle = new VostUtchetTitle();
        $podrobnieText = new VostUtchetText();
        $contact = new Contact();
        $social = new Social();
        return view('podrobnie__vostonavlivaem', ['podrobnieTitle' => $podrobnieTitle->all(), 'podrobnieText' => $podrobnieText->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function podrobnie__consultacia() {
        $podrobnieTitle = new VostConslTitle();
        $podrobnieText = new VostConslText();
        $social = new Social();
        $contact = new Contact();
        return view('podrobnie__consultacia', ['social' => $social->all(), 'podrobnieTitle' => $podrobnieTitle->all(), 'podrobnieText' => $podrobnieText->all(), 'contacts' => $contact->all()]);
    }

    public function podrobnie__youridicheskie() {
        $social = new Social();
        $podrobnieTitle = new PomogYourTitle();
        $podrobnieText = new PomogYourText();
        $contact = new Contact();
        return view('podrobnie__youridicheskie', ['social' => $social->all(), 'podrobnieTitle' => $podrobnieTitle->all(), 'podrobnieText' => $podrobnieText->all(), 'contacts' => $contact->all()]);
    }

    public function podrobnie__likvidacia() {
        $social = new Social();
        $podrobnieTitle = new PomogLicTitle();
        $podrobnieText = new PomogLicText();
        $contact = new Contact();
        return view('podrobnie__likvidacia', ['social' => $social->all(), 'podrobnieTitle' => $podrobnieTitle->all(), 'podrobnieText' => $podrobnieText->all(), 'contacts' => $contact->all()]);
    }

    public function podrobmie__upravlencheskie() {
        $social = new Social();
        $contact = new Contact();
        return view('podrobmie__upravlencheskie', ['social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function rersonalnue__danae() {
        $social = new Social();
        $Personal = new Personal();
        $contact = new Contact();
        return view('rersonalnue__danae', ['personal' => $Personal->all(), 'social' => $social->all(), 'contacts' => $contact->all()]);
    }

    public function review__check(Request $request) {
        $validated = $request->validate([
            'name' => 'required|max:255|min:4',
            'email' => 'required|max:255|min:4',
            'phone' => 'required|max:255|min:4',
            'message' => 'max:255|min:4',
        ]);

        $review = new Consultacia();
        $review->name = $request->input('name');
        $review->phone = $request->input('phone');
        $review->email = $request->input('email');
        $review->message = $request->input('message');

        $review->save();

        // Получаем данные из формы
        $message = "Новый клиент:\n\n" .
            "Имя: " . $request->input('name') . "\n" .
            "Email: " . $request->input('email') . "\n" .
            "Телефон: " . $request->input('phone') ."\n" .
            "Сообщение: \n" . $request->input('message') ."\n";
            // и так далее для других полей формы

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

            //return back()->with('success', 'Заявка успешно отправлена!');

        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка отправки заявки.');
        }

        return redirect()->route('home');
    }

    public function review__check1(ReviewCheck1Request $request) {
        $data = $request->validated();

        $review = new Tarif();
        $review->name = $data['name'];
        $review->phone = $data['phone'];
        $review->email = $data['email'];
        $review->product = $data['product'];
        $review->message = $data['message'];

        $review->save();

        $this->sendMessageTarif($data);

        return redirect()->route('home');
    }

    /**
     * @param array<string> $data
     * @return void
     */
    private function sendMessageTarif(array $data): void
    {
        // Получаем данные из формы
        $message = "Новый заказ:\n\n" .
            "Имя: " . $data['name'] . "\n" .
            "Email: " . $data['email'] . "\n" .
            "Телефон: " . $data['phone'] ."\n" .
            "Тариф: " . $data['product'] ."\n" .
            "Сообщение: \n" . $data['message'] ."\n";
        // и так далее для других полей формы

        $botToken = config('services.telegram.token'); // Ваш токен из @BotFather
        $chatId = config('services.telegram.chat_id'); // ID чата, в который нужно отправить сообщение

        try {
            $client = new Client();
            $client->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'form_params' => [
                    'chat_id' => $chatId,
                    'text' => $message,
                ],
            ]);

            //return back()->with('success', 'Заявка успешно отправлена!');
        } catch (GuzzleException $e) {
            back()->with('error', 'Ошибка отправки заявки.');
            return;
        }
    }
    private function sendMessage1(array $data): void
    {
        // Получаем данные из формы
        $message = "Новый заказ:\n\n" .
            "Имя: " . $data['name'] . "\n" .
            "Email: " . $data['email'] . "\n" .
            "Телефон: " . $data['phone'] ."\n" .
            "Тариф: " . $data['product'] ."\n" .
            "Сообщение: \n" . $data['message'] ."\n";
        // и так далее для других полей формы

        $botToken = config('services.telegram.token'); // Ваш токен из @BotFather
        $chatId = config('services.telegram.chat_id'); // ID чата, в который нужно отправить сообщение

        try {
            $client = new Client();
            $client->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'form_params' => [
                    'chat_id' => $chatId,
                    'text' => $message,
                ],
            ]);

            //return back()->with('success', 'Заявка успешно отправлена!');
        } catch (GuzzleException $e) {
            back()->with('error', 'Ошибка отправки заявки.');
            return;
        }
    }

    public function review__check2(Request $request) {
        $validated = $request->validate([
            'name' => 'required|max:255|min:4',
            'phone' => 'required|max:255|min:4',
        ]);

        $review = new Zvonok();
        $review->name = $request->input('name');
        $review->phone = $request->input('phone');

        $review->save();

        // Получаем данные из формы
        $message = "Кто то заказал звонок:\n\n" .
            "Имя: " . $request->input('name') . "\n" .
            "Телефон: " . $request->input('phone') ."\n";
        // и так далее для других полей формы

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

            //return back()->with('success', 'Заявка успешно отправлена!');

        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка отправки заявки.');
        }

        return redirect()->route('home');
    }

}
