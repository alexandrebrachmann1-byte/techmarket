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
        $keyword = $request->input('keyword', '');
        $categoryId = (int) $request->input('category_id', 0);
        $condition = $request->input('item_condition', '');
        $priceMin = (float) $request->input('price_min', 0);
        $priceMax = (float) $request->input('price_max', 0);
        $sort = $request->input('sort', 'newest');
        $listings = Listing::search($keyword, $categoryId, $condition, $priceMin, $priceMax, $sort);
        $categories = Category::all();
        $this->view('listings/index.twig', ['listings' => $listings,
                                            'categories' => $categories,
                                            'keyword' => $keyword,
                                            'categoryId' => $categoryId,
                                            'condition' => $condition,
                                            'priceMin' => $priceMin,
                                            'priceMax' => $priceMax,
                                            'sort' => $sort,
                                            'conditions' => Listing::CONDITIONS]);
    }

    public function show(Request $request): void
    {
        $id = (int) $request->param('id');
        $listing = Listing::findWithCategory($id);
        if ($listing === null){
            throw new HttpException(404,"Annonce introuvable");
        }
        $this->view('listings/show.twig', ['listing' => $listing,
                                           'conditions' => Listing::CONDITIONS]);
    }

    public function create(Request $request): void
    {
        $categories = Category::all();
        $this->view('listings/create.twig', ['categories' => $categories,
                                             'conditions' => Listing::CONDITIONS]);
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

        $error = $this->listingError($input);
        if ($error !== null){
            $this->session->flash('error', $error);
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/create');
            
        }

        $error = $this->photoError($_FILES['photo']);
        if ($error !== null){
            $this->session->flash('error', $error);
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/create');
            
        }
        
        Listing::insert([
            'user_id' => $this->auth->id(),
            'title' => trim($input->title),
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
                                            'listing' => $listing,
                                            'conditions' => Listing::CONDITIONS]);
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

        $error = $this->listingError($input);
        if ($error !== null){
            $this->session->flash('error', $error);
            $this->session->flash('old', $request->all());
            $this->redirect('/listings/' . $id . '/edit');
        }

        Listing::update($id, [
            'title' => trim($input->title),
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

    private function listingError(ListingInputDTO $input): ?string
    {
        $title = trim($input->title); 
        if ($title === '' || mb_strlen($title) > 100) {
            return 'Titre trop long ou inexistant.';
        }

        $price = $input->price;
        if ($price < 0) {
            return 'Prix négatif interdit.';
        }

        $item_condition = $input->item_condition;
        if (!array_key_exists($item_condition, Listing::CONDITIONS)) {
            return 'État du produit invalide.';
        }

        $category_id = $input->category_id;
        if (Category::find($category_id) === null) {
            return 'Choix de catégorie obligatoire.';
        }

        return null;
    }

    private function photoError(array $photo): ?string
    {
        if ($photo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        
        if ($photo['error'] !== UPLOAD_ERR_OK) {
            return "l'envoi a échoué";
        }

        if ($photo['size'] > 5 * 1024 * 1024) {
            return "photo trop lourde";
        }

        $types = ["image/jpeg", "image/png", "image/webp"];
        if (!in_array(mime_content_type($photo['tmp_name']), $types, true)) {
            return "Fichier non autorisé";
        }

        return null;
    }
}