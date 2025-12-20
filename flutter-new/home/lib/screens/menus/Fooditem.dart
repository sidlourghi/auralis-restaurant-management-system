import 'package:flutter/material.dart';
import 'package:home/screens/mainscreen/carte.dart';
import 'package:provider/provider.dart';

class FoodItem extends StatelessWidget {
  final String name;
  final String price;
  final String description;
  final String? imageUrl;

  const FoodItem({
    super.key,
    required this.name,
    required this.price,
    required this.description,
    this.imageUrl,
  });

  String imageurl(dynamic imageUrl) {
    try {
      if (imageUrl == null || imageUrl.toString().isEmpty) {
        print('Empty image URL, using placeholder');
        return 'https://via.placeholder.com/150';
      }

      final url = imageUrl.toString();
      if (url.startsWith('http') || url.startsWith('assets')) {
        return url;
      }

      print('Invalid image URL format: $url');
      return 'https://via.placeholder.com/150';
    } catch (e) {
      print('Image URL validation failed: $e');
      return 'https://via.placeholder.com/150';
    }
  }

  @override
  Widget build(BuildContext context) {
    final validatedImageUrl =
        imageUrl != null ? imageurl(imageUrl) : null;

    return GestureDetector(
      onTap: () {
        details(context, validatedImageUrl);
      },
      child: Card(
        elevation: 4,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              height: 140,
              decoration: BoxDecoration(
                color: Colors.brown.shade200,
                borderRadius: const BorderRadius.only(
                  topLeft: Radius.circular(12),
                  topRight: Radius.circular(12),
                ),
                image:
                    validatedImageUrl != null
                        ? DecorationImage(
                          image: NetworkImage(validatedImageUrl),
                          fit: BoxFit.cover,
                          onError: (exception, stackTrace) {
                            print('Failed to load image: $exception');
                          },
                        )
                        : null,
              ),
              child:
                  validatedImageUrl == null
                      ? const Center(
                        child: Icon(
                          Icons.restaurant,
                          color: Colors.brown,
                          size: 40,
                        ),
                      )
                      : null,
            ),
            Padding(
              padding: const EdgeInsets.all(12.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    name,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 8),
                  Text(
                    price,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 16,
                      color: Colors.brown,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  void details(BuildContext context, String? validatedImageUrl) {
    final instructionsController = TextEditingController();

    showDialog(
      context: context,
      builder:
          (context) => AlertDialog(
            contentPadding: EdgeInsets.zero,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(16),
            ),
            content: SingleChildScrollView(
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  Container(
                    height: 180,
                    decoration: BoxDecoration(
                      color: Colors.brown.shade200,
                      borderRadius: const BorderRadius.only(
                        topLeft: Radius.circular(16),
                        topRight: Radius.circular(16),
                      ),
                      image:
                          validatedImageUrl != null
                              ? DecorationImage(
                                image: NetworkImage(validatedImageUrl),
                                fit: BoxFit.cover,
                                onError: (exception, stackTrace) {
                                  print(
                                    ' Failed to load detail image: $exception',
                                  );
                                },
                              )
                              : null,
                    ),
                    child:
                        validatedImageUrl == null
                            ? const Center(
                              child: Icon(
                                Icons.restaurant,
                                color: Colors.brown,
                                size: 60,
                              ),
                            )
                            : null,
                  ),
                  Padding(
                    padding: const EdgeInsets.all(16.0),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Expanded(
                              child: Text(
                                name,
                                style: const TextStyle(
                                  fontSize: 22,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                            Text(
                              price,
                              style: const TextStyle(
                                fontSize: 20,
                                fontWeight: FontWeight.bold,
                                color: Colors.brown,
                              ),
                            ),
                          ],
                        ),
                        const SizedBox(height: 12),
                        Text(
                          description,
                          style: TextStyle(
                            fontSize: 16,
                            color: Colors.grey.shade700,
                          ),
                        ),
                        const SizedBox(height: 24),
                        const Text(
                          'Instructions',
                          style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                        const SizedBox(height: 8),
                        TextField(
                          controller: instructionsController,
                          maxLines: 3,
                          decoration: InputDecoration(
                            hintText: 'Your request?',
                            border: OutlineInputBorder(
                              borderRadius: BorderRadius.circular(8),
                            ),
                            filled: true,
                            fillColor: Colors.grey.shade100,
                          ),
                        ),
                        const SizedBox(height: 24),
                        SizedBox(
                          width: double.infinity,
                          height: 50,
                          child: ElevatedButton(
                            onPressed: () {
                              try {
                                final instructions =
                                    instructionsController.text;
                                final cartModel = Provider.of<CartModel>(
                                  context,
                                  listen: false,
                                );

                                final cartItem = CartItem(
                                  name: name,
                                  price: price,
                                  description: description,
                                  imageUrl: validatedImageUrl,
                                  instructions:
                                      instructions.isNotEmpty
                                          ? instructions
                                          : null,
                                  id: null,
                                );
                                cartModel.addToCart(cartItem);
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(
                                    content: Text('$name added to cart'),
                                    backgroundColor: Colors.brown,
                                  ),
                                );
                              } catch (e) {
                                print('Failed to add to cart: $e');
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(
                                    content: Text('Could not add to cart: $e'),
                                    backgroundColor: Colors.red,
                                  ),
                                );
                              }
                              Navigator.of(context).pop();
                            },
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.brown,
                              foregroundColor: Colors.white,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(8),
                              ),
                            ),
                            child: const Text(
                              'Add to Cart',
                              style: TextStyle(fontSize: 18),
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
            ),
          ),
    );
  }
}
