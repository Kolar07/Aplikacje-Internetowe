<?php
namespace app\controllers;

use core\App;
use core\Utils;
use core\RoleUtils;
use core\ParamUtils;

class CalcCtrl {
    private $form;
    private $result;

    public function __construct() {
        $this->form = new \stdClass();
        $this->result = null;
    }

    public function getParams() {
        $this->form->amount = ParamUtils::getFromRequest('amount');
        $this->form->years = ParamUtils::getFromRequest('years');
        $this->form->rate = ParamUtils::getFromRequest('rate');
    }

    public function validate() {
        if (!(isset($this->form->amount) && isset($this->form->years) && isset($this->form->rate))) {
            return false;
        }

        if ($this->form->amount == "") Utils::addErrorMessage('Nie podano kwoty kredytu.');
        if ($this->form->years == "") Utils::addErrorMessage('Nie podano liczby lat.');
        if ($this->form->rate == "") Utils::addErrorMessage('Nie podano oprocentowania.');

        if (App::getMessages()->isError()) return false;

        if (!is_numeric($this->form->amount) || $this->form->amount <= 0) {
            Utils::addErrorMessage('Kwota kredytu musi być liczbą większą od zera.');
        }
        if (!is_numeric($this->form->years) || $this->form->years <= 0) {
            Utils::addErrorMessage('Liczba lat musi być większa od zera.');
        }
        if (!is_numeric($this->form->rate) || $this->form->rate < 0) {
            Utils::addErrorMessage('Oprocentowanie musi być liczbą nieujemną.');
        }

        return !App::getMessages()->isError();
    }

    public function action_calcCompute() {
        $this->getParams();

        if ($this->validate()) {
            $amount = floatval($this->form->amount);
            $years = intval($this->form->years);
            $rate = floatval($this->form->rate);

            if ($amount > 50000 && !RoleUtils::inRole('admin')) {
                Utils::addErrorMessage('Tylko administrator może symulować kredyty powyżej 50 000 zł.');
            } else {
                $months = $years * 12;
                $monthlyCapital = $amount / $months;
                $monthlyInterest = ($amount * ($rate / 100)) / 12;
                $this->result = round($monthlyCapital + $monthlyInterest, 2);

                // Zapis wyniku do bazy danych
                try {
                    $rola = RoleUtils::inRole('admin') ? 'admin' : 'user';
                    App::getDB()->insert("wyniki", [
                        "kwota" => $amount,
                        "lata" => $years,
                        "oprocentowanie" => $rate,
                        "rata" => $this->result,
                        "rola" => $rola,
                        "data_utworzenia" => date("Y-m-d H:i:s")
                    ]);
                    Utils::addInfoMessage('Obliczenia zapisano w bazie danych.');
                } catch (\PDOException $e) {
                    Utils::addErrorMessage('Błąd zapisu do bazy: ' . $e->getMessage());
                }
            }
        }
        $this->generateView();
    }

    public function action_calcShow() {
        $this->generateView();
    }

    public function generateView() {
        // Pobranie historii obliczeń z bazy danych
        $rekordy = [];
        try {
            $rekordy = App::getDB()->select("wyniki", "*", [
                "ORDER" => ["id" => "DESC"]
            ]);
        } catch (\PDOException $e) {
            Utils::addErrorMessage('Błąd odczytu bazy: ' . $e->getMessage());
        }

        App::getSmarty()->assign('form', $this->form);
        App::getSmarty()->assign('result', $this->result);
        App::getSmarty()->assign('rekordy', $rekordy);
        App::getSmarty()->assign('isAdmin', \core\RoleUtils::inRole('admin'));
        App::getSmarty()->display('CalcView.tpl');
    }
}