<?php

namespace App\Controllers;
use App\Models\Payment_model;

class Redeem extends BaseController
{
    public function index(): string
    {
        return view('redeem');
    }
    public function save()
    {
        $response=array();
        $model = new Payment_model();
        $data = array(
            'customer_no'        => $this->request->getPost('customer_no'),
            'card_no' => $this->request->getPost('card_no'),
            'balance' => $this->request->getPost('balance'),
        );
        //exit();
        if($this->db->table('payment')->insert($data)){
            $response['status'] = 0;
        }else{
            $response['status'] = 1;
        }
        return json_decode($response);
    }
    public function validateGiftCard()
    {
        $cardNumber = $this->request->getPost('card_no');
        //$cardNumber = 'VPMG-ZNLT-A4F5-CRPK';
        //echo $cardNumber;
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://etesting.space/wp-json/wc-pimwick/v1/pw-gift-cards',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => array(
            'Authorization: Basic Y2tfYWQ3MTNiYzM5OWY4ZDYzZGE4MWEzNTgzMDU3YjNlN2IzZDA4OTlkNDpjc19lZTAyNTkwNzRiZGU1NTNjZTIwMDhlNmUwY2QzOTk0Zjk5ZGE3N2Q1',
            'Cookie: mailpoet_page_view=%7B%22timestamp%22%3A1704794782%7D'
          ),
        ));
        $status = 1;
        $cardNo=$balance=$cardId=0;
        $response=array();
        if(($html = curl_exec($curl)) === false){
            echo 'Curl error: ' . curl_error($curl);
            curl_close($curl);
        }else{
            $result = json_decode($html);
            curl_close($curl);
           foreach($result as $re){
               if($cardNumber==$re->number){
                    $status = 0;
                    $balance = number_format($re->balance,2);
                    $cardNo = $re->number;
                    $cardId = $re->pimwick_gift_card_id;
                    break;
               }
           }
        }
        $response['status'] = $status;
        $response['balance'] = $balance;
        $response['cardNumber'] = $cardNo;
        $response['card_id'] = $cardId;
        return json_encode($response);
    }
    public function updateBalance()
    {
        $card_id = $this->request->getPost('card_id');
       $curl = curl_init();
       curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://etesting.space/wp-json/wc-pimwick/v1/pw-gift-cards/$card_id',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
           CURLOPT_SSL_VERIFYPEER => false,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'PUT',
          CURLOPT_POSTFIELDS =>'{
            "meta_data": [
                {
                    "key": "balance",
                    "value": "401"
                }
            ]
        }  ',
          CURLOPT_HTTPHEADER => array(
            'Content-Type: text/plain',
            'Authorization: Basic Y2tfYWQ3MTNiYzM5OWY4ZDYzZGE4MWEzNTgzMDU3YjNlN2IzZDA4OTlkNDpjc19lZTAyNTkwNzRiZGU1NTNjZTIwMDhlNmUwY2QzOTk0Zjk5ZGE3N2Q1',
            'Cookie: mailpoet_page_view=%7B%22timestamp%22%3A1704884231%7D'
          ),
        ));
        $response=array();
        if(($html = curl_exec($curl)) === false){
            echo 'Curl error: ' . curl_error($curl);
            curl_close($curl);
            $response['status'] = 1;
        }else{
            $result = json_decode($html);
            curl_close($curl);
            $response['status'] = 0;
        }
        return json_encode($response);
    }
}
