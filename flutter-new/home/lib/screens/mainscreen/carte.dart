import 'package:flutter/foundation.dart';

class CartItem {
  final String name;
  final String
  price; 
  final String description;
  final String? imageUrl;
  String? instructions;
  int quantity;

  CartItem({
    required this.name,
    required this.price, 
    required this.description,
    this.imageUrl,
    this.instructions,
    this.quantity = 1,
    required id,
  });

  double getPriceValue() {
    String numericString = price.replaceAll(RegExp(r'[^0-9.]'), '');
    return double.parse(numericString);
  }

  String get formattedPrice => 'DA${getPriceValue().toStringAsFixed(2)}';
}

class CartModel extends ChangeNotifier {
  final List<CartItem> itemss = [];

  List<CartItem> get items => itemss;

  int get itemCount {
    return itemss.fold(0, (sum, item) => sum + item.quantity);
  }

  double get subtotal {
    return itemss.fold(
      0.0,
      (sum, item) => sum + (item.getPriceValue() * item.quantity),
    );
  }

  double get deliveryFee => 150.0; 

  double get discount => itemss.isEmpty ? 0.0 : 200.0; 

  double get total => subtotal + deliveryFee - discount;

  String formatPrice(double value) {
    return 'DA${value.toStringAsFixed(2)}';
  }

  void addToCart(CartItem newItem) {
    final existingIndex = itemss.indexWhere(
      (item) => item.name == newItem.name,
    );

    if (existingIndex >= 0) {
      itemss[existingIndex].quantity += 1;
      itemss[existingIndex].instructions = newItem.instructions;
    } else {
      itemss.add(newItem);
    }

    notifyListeners();
  }

  void increaseQty(int index) {
    if (index >= 0 && index < itemss.length) {
      itemss[index].quantity += 1;
      notifyListeners();
    }
  }

  void decreaseQty(int index) {
    if (index >= 0 && index < itemss.length) {
      if (itemss[index].quantity > 1) {
        itemss[index].quantity -= 1;
      } else {
        itemss.removeAt(index);
      }
      notifyListeners();
    }
  }

  void emptyCart() {
    itemss.clear();
    notifyListeners();
  }
}
