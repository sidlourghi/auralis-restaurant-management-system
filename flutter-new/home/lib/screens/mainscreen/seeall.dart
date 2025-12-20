import 'package:flutter/material.dart';
import 'package:home/screens/menus/combox.dart';
import 'package:home/screens/menus/Beverages.dart';
import 'package:home/screens/menus/Burgermenu.dart';
import 'package:home/screens/menus/Chikenwings.dart';
import 'package:home/screens/menus/Dounuts.dart';
import 'package:home/screens/menus/Frenchfries.dart';
import 'package:home/screens/menus/Icecream.dart';
import 'package:home/screens/menus/Pizzamenu.dart';
import 'package:home/screens/menus/Salade.dart';
import 'package:home/screens/menus/Sandwich.dart';
import 'package:home/screens/menus/SteakMenus.dart';
import 'package:home/screens/menus/Taco.dart';

class SeeAllScreen extends StatelessWidget {
  const SeeAllScreen({super.key});

  final List<Map<String, dynamic>> categoris = const [
    {
      'title': 'Popular',
      'items': [
        {
          'name': 'Burger',
          'type': 'Fast Food',
          'ingredients': 'Beef, Cheese, Lettuce, Tomato, Bun',
          'icon': Icons.lunch_dining,
          'color': Color(0xFFF57C00),
          'route': BurgerMenuScreen(),
        },
        {
          'name': 'Pizza',
          'type': 'Italian',
          'ingredients': 'Dough, Tomato Sauce, Cheese, Pepperoni',
          'icon': Icons.local_pizza,
          'color': Color(0xFFD32F2F),
          'route': PizzaMenuScreen(),
        },
        {
          'name': 'French Fries',
          'type': 'Snack',
          'ingredients': 'Potatoes, Salt, Oil',
          'icon': Icons.restaurant,
          'color': Color(0xFFFFB74D),
          'route': FrenchFriesMenuScreen(),
        },
        {
          'name': 'Ice Cream',
          'type': 'Dessert',
          'ingredients': 'Milk, Sugar, Cream, Vanilla',
          'icon': Icons.icecream,
          'color': Color(0xFF81C784),
          'route': IceCreamMenuScreen(),
        },
        {
          'name': 'Beverages',
          'type': 'Drinks',
          'ingredients': 'Water, Sugar, Flavorings',
          'icon': Icons.local_drink,
          'color': Color(0xFF42A5F5),
          'route': BeveragesMenuScreen(),
        },
      ],
    },
    {
      'title': 'Healthy Options',
      'items': [
        {
          'name': 'Salad',
          'type': 'Healthy',
          'ingredients': 'Lettuce, Tomatoes, Cucumbers, Dressing',
          'icon': Icons.eco,
          'color': Color(0xFF66BB6A),
          'route': SaladMenuScreen(),
        },
        {
          'name': 'Sandwich',
          'type': 'Snack',
          'ingredients': 'Bread, Ham, Cheese, Lettuce',
          'icon': Icons.breakfast_dining,
          'color': Color(0xFFBA68C8),
          'route': SandwichMenuScreen(),
        },
      ],
    },
    {
      'title': 'Special Menu',
      'items': [
        {
          'name': 'Taco',
          'type': 'Mexican',
          'ingredients': 'Tortilla, Beef, Lettuce, Cheese, Salsa',
          'icon': Icons.food_bank,
          'color': Color(0xFFFF8A65),
          'route': TacoMenuScreen(),
        },
        {
          'name': 'Chicken Wings',
          'type': 'Snack',
          'ingredients': 'Chicken, Sauce, Spices',
          'icon': Icons.dinner_dining,
          'color': Color(0xFFFFB74D),
          'route': ChickenWingsMenuScreen(),
        },
      ],
    },
    {
      'title': 'Premium Selection',
      'items': [
        {
          'name': 'Steak',
          'type': 'Grill',
          'ingredients': 'Beef, Salt, Pepper, Butter',
          'icon': Icons.set_meal,
          'color': Color(0xFFE57373),
          'route': SteakMenuScreen(),
        },
        {
          'name': 'Donuts',
          'type': 'Dessert',
          'ingredients': 'Flour, Sugar, Yeast, Glaze',
          'icon': Icons.donut_small,
          'color': Color(0xFFFFCC80),
          'route': DonutsMenuScreen(),
        },
      ],
    },
    {
      'title': 'combox',
      'items': [
        {
          'name': 'Combox',
          'type': 'Speacial combox',
          'ingredients': 'Always a suprise',
          'icon': Icons.fastfood_rounded,
          'color': Color.fromARGB(255, 255, 128, 128),
          'route': Comboxscreen(),
        },
      ],
    },
  ];

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: CustomScrollView(
        slivers: [
          SliverAppBar(
            expandedHeight: 60,
            floating: false,
            pinned: true,
            backgroundColor: Theme.of(context).primaryColor,
            flexibleSpace: FlexibleSpaceBar(
              title: const Text(
                'Menus',
                style: TextStyle(
                  fontWeight: FontWeight.bold,
                  color: Colors.white,
                ),
              ),
              background: Container(
                decoration: BoxDecoration(
                  gradient: LinearGradient(
                    begin: Alignment.topCenter,
                    end: Alignment.bottomCenter,
                    colors: [Colors.orange.shade800, Colors.orange.shade500],
                  ),
                ),
              ),
            ),
          ),
          SliverList(
            delegate: SliverChildBuilderDelegate((context, index) {
              return categorysection(
                context,
                categoris[index]['title'],
                categoris[index]['items'],
              );
            }, childCount: categoris.length),
          ),
        ],
      ),
    );
  }

  Widget categorysection(
    BuildContext context,
    String title,
    List<Map<String, dynamic>> items,
  ) {
    return Padding(
      padding: const EdgeInsets.all(16.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Text(
                title,
                style: const TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.bold,
                ),
              ),
            ],
          ),
          const SizedBox(height: 10),
          SizedBox(
            height: 220,
            child: ListView.builder(
              scrollDirection: Axis.horizontal,
              itemCount: items.length,
              itemBuilder: (context, index) {
                final item = items[index];
                return GestureDetector(
                  onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(builder: (context) => item['route']),
                    );
                  },
                  child: Container(
                    width: 180,
                    margin: const EdgeInsets.only(right: 12),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(15),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.grey.withOpacity(0.2),
                          spreadRadius: 1,
                          blurRadius: 6,
                          offset: const Offset(0, 3),
                        ),
                      ],
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Container(
                          height: 120,
                          decoration: BoxDecoration(
                            color: item['color'].withOpacity(0.2),
                            borderRadius: const BorderRadius.only(
                              topLeft: Radius.circular(15),
                              topRight: Radius.circular(15),
                            ),
                          ),
                          child: Center(
                            child: Icon(
                              item['icon'],
                              size: 60,
                              color: item['color'],
                            ),
                          ),
                        ),
                        Padding(
                          padding: const EdgeInsets.all(12),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                item['name'],
                                style: const TextStyle(
                                  fontSize: 18,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Text(
                                item['type'],
                                style: TextStyle(
                                  fontSize: 14,
                                  color: Colors.grey.shade600,
                                  fontWeight: FontWeight.w500,
                                ),
                              ),
                              const SizedBox(height: 8),
                              Row(
                                children: [
                                  Icon(
                                    Icons.arrow_forward,
                                    size: 16,
                                    color: Colors.orange.shade700,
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
              },
            ),
          ),
          const SizedBox(height: 20),
        ],
      ),
    );
  }
}
