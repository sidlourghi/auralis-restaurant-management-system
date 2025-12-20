import 'dart:async';
import 'dart:io';
import 'package:flutter/material.dart';
import 'package:home/screens/menus/combox.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:provider/provider.dart';
import 'package:home/screens/mainscreen/carte.dart';
import 'package:home/screens/menus/Beverages.dart';
import 'package:home/screens/menus/Burgermenu.dart';
import 'package:home/screens/menus/Pizzamenu.dart';
import 'package:home/screens/menus/Salade.dart';
import 'package:home/screens/menus/Sandwich.dart';
import 'package:home/screens/menus/SteakMenus.dart';

class SearchScreen extends StatefulWidget {
  const SearchScreen({super.key});

  @override
  _SearchScreenState createState() => _SearchScreenState();
}

class _SearchScreenState extends State<SearchScreen> {
  final List<Map<String, dynamic>> categories = [
    {
      'name': 'Beverages',
      'icon': Icons.local_drink,
      'screen': () => BeveragesMenuScreen(),
    },
    {
      'name': 'Burger',
      'icon': Icons.fastfood,
      'screen': () => BurgerMenuScreen(),
    },
    {
      'name': 'Pizza Menu',
      'icon': Icons.local_pizza,
      'screen': () => PizzaMenuScreen(),
    },
    {
      'name': 'Salad',
      'icon': Icons.local_dining,
      'screen': () => SaladMenuScreen(),
    },
    {
      'name': 'Sandwich',
      'icon': Icons.lunch_dining,
      'screen': () => SandwichMenuScreen(),
    },
    {
      'name': 'Steak',
      'icon': Icons.set_meal,
      'screen': () => SteakMenuScreen(),
    },
    {
      'name': 'combox',
      'icon': Icons.fastfood_rounded,
      'screen': () => Comboxscreen(),
    },
  ];

  final List<Map<String, dynamic>> recommendations = [
    {
      'id': 1,
      'name': 'Classic Cheeseburger',
      'rating': '4.8',
      'price': '850',
      'description': 'Classic cheeseburger with all the fixings',
      'image': 'http://192.168.1.5/images/classic cheese burger.webp',
      'category': 'Burger',
    },
    {
      'id': 7,
      'name': 'Margherita Pizza',
      'rating': '4.5',
      'price': '600',
      'description': 'Fresh vegetables on a crispy crust',
      'image': 'http://192.168.1.5/images/marga.jpg',
      'category': 'Pizza',
    },
    {
      'id': 55,
      'name': 'Ribeye Steak',
      'rating': '4.9',
      'price': '2500',
      'description': 'Juicy ribeye steak cooked to perfection',
      'image': 'http://192.168.1.5/images/ribeye.jpg',
      'category': 'Steak',
    },
  ];

  List<Map<String, dynamic>> searchedcategories = [];
  List<Map<String, dynamic>> searcheddishes = [];
  final TextEditingController searchcontroler = TextEditingController();
  bool searching = false;
  bool loading = false;

  @override
  void initState() {
    super.initState();
    searchedcategories = categories;
  }

  Future<void> searchdishcategories(String query) async {
    if (query.isEmpty) {
      setState(() {
        searchedcategories = categories;
        searcheddishes = [];
        searching = false;
      });
      return;
    }

    setState(() {
      loading = true;
    });

    try {
      final url = Uri.parse('http://192.168.1.5/php/search.php?query=$query');

      final response = await http.get(url).timeout(const Duration(seconds: 10));
      if (response.statusCode == 200) {
        try {
          List<dynamic> searchResults = json.decode(response.body);

          setState(() {
            searcheddishes =
                searchResults.map((dish) {
                  return {
                    'id': dish['id'] ?? 0,
                    'name': dish['name'] ?? 'Unknown Dish',
                    'price': dish['price'] ?? '00.00',
                    'category': dish['category'] ?? 'Uncategorized',
                    'description': 'No description available',
                    'image': fiximage(dish['image']),
                    'rating': '4.0',
                  };
                }).toList();

            searchedcategories =
                categories
                    .where(
                      (category) => category['name'].toLowerCase().contains(
                        query.toLowerCase(),
                      ),
                    )
                    .toList();

            searching = true;
          });
        } catch (e) {
          ScaffoldMessenger.of(context).showSnackBar(
            SnackBar(
              content: Text('Error parsing response: $e'),
              backgroundColor: Colors.red,
            ),
          );
        }
      } else {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Server error: ${response.statusCode}'),
            backgroundColor: Colors.red,
          ),
        );
      }
    } on TimeoutException catch (e) {
      print('Request timed out: $e');
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Request timed out'),
          backgroundColor: Colors.orange,
        ),
      );
    } on SocketException catch (e) {
      print('Network error: $e');
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('Network connection failed'),
          backgroundColor: Colors.red,
        ),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e'), backgroundColor: Colors.red),
      );
    } finally {
      setState(() {
        loading = false;
      });
    }
  }

  String fiximage(dynamic imageUrl) {
    try {
      if (imageUrl == null || imageUrl.toString().isEmpty) {
        print(' Empty image URL, using placeholder');
        return 'https://via.placeholder.com/150';
      }

      final url = imageUrl.toString();
      if (url.startsWith('http') || url.startsWith('assets')) {
        return url;
      }

      print(' Invalid image URL format: $url');
      return 'https://via.placeholder.com/150';
    } catch (e) {
      print(' Image URL validation failed: $e');
      return 'https://via.placeholder.com/150';
    }
  }

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: Scaffold(
        body: ListView(
          children: [
            Padding(
              padding: const EdgeInsets.all(20.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Search Food',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      CircleAvatar(
                        radius: 15,
                        backgroundColor: Colors.amber[700],
                        child: const Text('👤', style: TextStyle(fontSize: 12)),
                      ),
                    ],
                  ),
                  const SizedBox(height: 20),
                  Container(
                    decoration: BoxDecoration(
                      color: Colors.grey[200],
                      borderRadius: BorderRadius.circular(15),
                    ),
                    child: TextField(
                      controller: searchcontroler,
                      onChanged: searchdishcategories,
                      decoration: InputDecoration(
                        hintText: 'Search for categories or dishes...',
                        prefixIcon: const Icon(Icons.search),
                        border: InputBorder.none,
                      ),
                    ),
                  ),
                  const SizedBox(height: 20),
                  if (loading)
                    Center(
                      child: CircularProgressIndicator(color: Colors.orange),
                    )
                  else if (searching) ...[
                    if (searcheddishes.isNotEmpty) ...[
                      const Text(
                        'Search Results',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      const SizedBox(height: 15),
                      SizedBox(
                        height: 200,
                        child: ListView.builder(
                          scrollDirection: Axis.horizontal,
                          itemCount: searcheddishes.length,
                          itemBuilder: (context, index) {
                            return dishitem(searcheddishes[index]);
                          },
                        ),
                      ),
                      const SizedBox(height: 20),
                    ],
                  ],
                  const Text(
                    'Categories',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 15),
                  Wrap(
                    spacing: 10,
                    runSpacing: 10,
                    children:
                        searchedcategories.map((category) {
                          return categorybutton(
                            category['name'],
                            category['icon'],
                            () {
                              searchcontroler.text = category['name'];
                              searchdishcategories(category['name']);
                            },
                          );
                        }).toList(),
                  ),
                  const SizedBox(height: 20),
                  const Text(
                    'Recommended for you',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
                  ),
                  const SizedBox(height: 15),
                  SizedBox(
                    height: 200,
                    child: ListView.builder(
                      scrollDirection: Axis.horizontal,
                      itemCount: recommendations.length,
                      itemBuilder: (context, index) {
                        return recomndations(recommendations[index]);
                      },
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

  Widget categorybutton(String label, IconData icon, VoidCallback onPressed) {
    return GestureDetector(
      onTap: () {
        final category = categories.firstWhere((cat) => cat['name'] == label);

        if (category['screen'] != null) {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => category['screen']()),
          );
        }
      },
      child: Column(
        children: [
          Container(
            padding: const EdgeInsets.all(15),
            decoration: BoxDecoration(
              color: Colors.orange.withOpacity(0.1),
              shape: BoxShape.circle,
            ),
            child: Icon(icon, color: Colors.orange, size: 30),
          ),
          const SizedBox(height: 8),
          Text(
            label,
            style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500),
          ),
        ],
      ),
    );
  }

  Widget dishitem(Map<String, dynamic> dish) {
    return GestureDetector(
      onTap: () {
        dishdetails(context, dish);
      },
      child: Container(
        width: 180,
        margin: const EdgeInsets.only(right: 15),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(15),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.05),
              blurRadius: 10,
              offset: const Offset(0, 5),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: double.infinity,
              height: 100,
              decoration: BoxDecoration(
                borderRadius: const BorderRadius.vertical(
                  top: Radius.circular(15),
                ),
                color: Colors.grey[300],
                image: DecorationImage(
                  image: NetworkImage(dish['image']),
                  fit: BoxFit.cover,
                ),
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(12.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    dish['name'],
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 5),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Row(
                        children: [
                          const Icon(Icons.star, color: Colors.amber, size: 16),
                          const SizedBox(width: 5),
                          Text(
                            dish['rating'],
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 14,
                            ),
                          ),
                        ],
                      ),
                      Text(
                        'DA${dish['price']}',
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                          color: Colors.orange,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget recomndations(Map<String, dynamic> dish) {
    return GestureDetector(
      onTap: () {
        dishdetails(context, dish);
      },
      child: Container(
        width: 180,
        margin: const EdgeInsets.only(right: 15),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(15),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.05),
              blurRadius: 10,
              offset: const Offset(0, 5),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: double.infinity,
              height: 100,
              decoration: BoxDecoration(
                borderRadius: const BorderRadius.vertical(
                  top: Radius.circular(15),
                ),
                color: Colors.grey[300],
                image: DecorationImage(
                  image: NetworkImage(dish['image']),
                  fit: BoxFit.cover,
                ),
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(12.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    dish['name'],
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                    ),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 5),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Row(
                        children: [
                          const Icon(Icons.star, color: Colors.amber, size: 16),
                          const SizedBox(width: 5),
                          Text(
                            dish['rating'],
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 14,
                            ),
                          ),
                        ],
                      ),
                      Text(
                        'DA${dish['price']}',
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                          color: Colors.orange,
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  void dishdetails(BuildContext context, Map<String, dynamic> dish) {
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
                      image: DecorationImage(
                        image: NetworkImage(dish['image']),
                        fit: BoxFit.cover,
                      ),
                    ),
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
                                dish['name'],
                                style: const TextStyle(
                                  fontSize: 22,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                            Text(
                              'DA${dish['price']}',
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
                          dish['description'] ??
                              'Delicious dish for your enjoyment',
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
                              final instructions = instructionsController.text;

                              try {
                                final cartModel = Provider.of<CartModel>(
                                  context,
                                  listen: false,
                                );

                                final cartItem = CartItem(
                                  name: dish['name'],
                                  price: 'DA${dish['price']}',
                                  description:
                                      dish['description'] ?? 'Delicious dish',
                                  imageUrl: dish['image'],
                                  instructions:
                                      instructions.isNotEmpty
                                          ? instructions
                                          : null,
                                  id: null,
                                );
                                cartModel.addToCart(cartItem);
                                ScaffoldMessenger.of(context).showSnackBar(
                                  SnackBar(
                                    content: Text(
                                      '${dish['name']} added to cart',
                                    ),
                                    backgroundColor: Colors.brown,
                                  ),
                                );
                              } catch (e) {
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
