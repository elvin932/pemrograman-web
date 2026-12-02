<?php
namespace App\Http\Controllers;
use App\Models\{GadgetSwap,Program};
class GadgetController {
 public function index(){
 $model=new GadgetSwap('GadgetSwap','Temukan perangkat Galaxy favoritmu dengan pengalaman belanja yang simpel.','2026',['Pencarian dan filter smartphone','Wishlist produk favorit','Keranjang belanja','Trade-in gadget']);
 return view('home',['siteName'=>$model->getName(),'description'=>$model->getDescription(),'year'=>$model->getYear(),'features'=>$model->getFeatures(),'categories'=>$model->getCategories(),'programs'=>Program::all()]);
 }
}
