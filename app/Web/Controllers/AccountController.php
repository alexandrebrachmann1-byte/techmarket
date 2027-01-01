<?php

declare(strict_types=1);

namespace App\Web\Controllers;

use Core\Controller;
use Core\Request;
use Core\ValidationException;
use App\DTO\AccountInputDTO;
use App\Models\User;


final class AccountController extends Controller
{

    public function edit(Request $request): void
    {
        $user = $this->auth->user();
        $this->view('account/edit.twig', ['user' => $user]);
    }

    public function update(Request $request): void
    {
        try {
            $input = AccountInputDTO::fromArray($request->all());
        } catch (ValidationException $e) {
            $this->session->flash('errors', $e->errors);
            $this->session->flash('old', $request->all());
            $this->redirect('/account');
        }

        $username = trim($input->username); 
        if ($username === '' || mb_strlen($username) > 100) {
            $this->session->flash('error', 'Nom d\'utilisateur invalide.'); 
            $this->session->flash('old', $request->all());
            $this->redirect('/account');
        }

        $email = strtolower(trim($input->email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->flash('error', 'Adresse email invalide.'); 
            $this->session->flash('old', $request->all());
            $this->redirect('/account');
        }
        
        $exist = User::findByUsername($username);
        $id = $this->auth->id();
        if ($exist !== null && $id !== $exist['id']) {
            $this->session->flash('error', 'Nom d\'utilisateur déjà utilisé.'); 
            $this->session->flash('old', $request->all());
            $this->redirect('/account');
        }

        $exist = User::findByEmail($email);
        if ($exist !== null && $id !== $exist['id']) {
            $this->session->flash('error', 'Adresse email déjà utilisé.'); 
            $this->session->flash('old', $request->all());
            $this->redirect('/account');
        }

        User::update($this->auth->id(), ['username' => $username,
                                         'email' => $email]);
        
        $this->session->flash('success', 'Profil mis à jour.'); 
        $this->redirect('/account');
    }
}