<?php

declare(strict_types=1);

namespace App\Web\Controllers;

use Core\Controller;
use Core\Request;
use App\Models\Listing;
use App\Models\Category;
use App\DTO\ListingInputDTO;
use Core\HttpException;
use Core\ValidationException;

final class ListingController extends Controller
{
        
    public function index(Request $request): void
    {
        $listings = Listing::all();
        $this->view('listings/index.twig', ['listings' => $listings]);
    }

    public function show(Request $request): void
    {
        $id = (int) $request->param('id');
        $listing = Listing::find($id);
        if ($listing === null){
            throw new HttpException(404,"Annonce introuvable");
        }
        $this->view('listings/show.twig', ['listing' => $listing]);
    }

    public function create(Request $request): void
    {
        $categories = Category::all();
        $this->view('listings/create.twig', ['categories' => $categories]);
    }

    public function store(Request $request): void
    {
        try {
            $input = ListingInputDTO::fromArray($request->all());
        } catch (ValidationException $e) {
            $this->session->flash('errors', $e->errors);
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/create');
        }

        $title = trim($input->title); 
        if ($title === '' || mb_strlen($title) > 100) {
            $this->session->flash('error', 'Titre trop long ou inexistant');
            $this->session->flash('old', $request->all());          
            $this->redirect('/listings/create');
        }

        $price = $input->price;
        if ($price < 0) {
            $this->session->flash('error', 'Prix négatif interdit');
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/create');
        }

        $item_condition = $input->item_condition;
        $conditions = ["new", "like_new", "good", "fair", "for_parts"];
        if (!in_array($item_condition, $conditions, true)) {
            $this->session->flash('error', 'Etat du produit invalide');
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/create');
        }

        $category_id = $input->category_id;
        if (Category::find($category_id) === null) {
            $this->session->flash('error', 'Choix de categorie obligatoire');
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/create');
        }

        Listing::insert([
            'user_id' => $this->auth->id(),
            'title' => $title,
            'description' => $input->description,
            'price' => $input->price,
            'item_condition' => $input->item_condition,
            'category_id' => $input->category_id
        ]);

        $this->session->flash('success', 'Annonce publiée.');
        $this->redirect('/listings');
    }

    public function edit(Request $request): void
    {
        $id = (int) $request->param('id');
        $listing = Listing::find($id);
        if ($listing === null){
            throw new HttpException(404,"Annonce introuvable.");
        }

        if ($listing['user_id'] !== $this->auth->id()) {
            throw new HttpException(403,"Vous ne pouvez pas modifier cette annonce.");
        }

        $categories = Category::all();
        $this->view('listings/edit.twig', ['categories' => $categories,
                                              'listing' => $listing]);
    }

    public function update(Request $request): void
    {
        $id = (int) $request->param('id');
        $listing = Listing::find($id);
        if ($listing === null){
            throw new HttpException(404,"Annonce introuvable.");
        }

        if ($listing['user_id'] !== $this->auth->id()) {
            throw new HttpException(403,"Vous ne pouvez pas modifier cette annonce.");
        }

        try {
            $input = ListingInputDTO::fromArray($request->all());
        } catch (ValidationException $e) {
            $this->session->flash('errors', $e->errors);
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/' . $id . '/edit');
        }

        $title = trim($input->title); 
        if ($title === '' || mb_strlen($title) > 100) {
            $this->session->flash('error', 'Titre trop long ou inexistant');
            $this->session->flash('old', $request->all());          
            $this->redirect('/listings/' . $id . '/edit');
        }

        $price = $input->price;
        if ($price < 0) {
            $this->session->flash('error', 'Prix négatif interdit');
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/' . $id . '/edit');
        }

        $item_condition = $input->item_condition;
        $conditions = ["new", "like_new", "good", "fair", "for_parts"];
        if (!in_array($item_condition, $conditions, true)) {
            $this->session->flash('error', 'Etat du produit invalide');
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/' . $id . '/edit');
        }

        $category_id = $input->category_id;
        if (Category::find($category_id) === null) {
            $this->session->flash('error', 'Choix de categorie obligatoire');
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/' . $id . '/edit');
        }

        Listing::update($id, [
            'title' => $title,
            'description' => $input->description,
            'price' => $input->price,
            'item_condition' => $input->item_condition,
            'category_id' => $input->category_id
        ]);

        $this->session->flash('success', 'Annonce modifiée.');
        $this->redirect('/listings/' . $id);
    }

    public function delete(Request $request): void
    {
        $id = (int) $request->param('id');
        $listing = Listing::find($id);
        if ($listing === null){
            throw new HttpException(404,"Annonce introuvable.");
        }

        if ($listing['user_id'] !== $this->auth->id()) {
            throw new HttpException(403,"Vous ne pouvez pas supprimer cette annonce.");
        }

        Listing::delete($id);
        $this->session->flash('success', 'Annonce supprimée.');
        $this->redirect('/listings');
    }
}