<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Ai\Agents\SalesCoach;
use Laravel\Ai\Exceptions\ProviderOverloadedException;

class AiController extends Controller
{
    public function showForm()
    {
        return view('ask');
    }

    public function submitForm(Request $request)
    {
        $question = $request->input('question');

        $text = '';

        for ($i = 0; $i < 3; $i++) {
            try {
                $response = (new SalesCoach)->prompt($question);
                $text = $response->text;
                break;
            } catch (ProviderOverloadedException $e) {
                sleep(2);
            }
        }

        if (empty($text)) {
            $text = "AI provider is overloaded. Try again later.";
        }

        return view('ask', ['response' => $text]);
    }
}