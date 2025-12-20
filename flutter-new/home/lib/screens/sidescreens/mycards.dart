import 'package:flutter/material.dart';
import 'package:home/screens/sidescreens/addcards.dart';
import 'package:shared_preferences/shared_preferences.dart';

class MyCardsPage extends StatefulWidget {
  const MyCardsPage({super.key});

  @override
  _MyCardsPageState createState() => _MyCardsPageState();
}

class _MyCardsPageState extends State<MyCardsPage> {
  List<Map<String, String>> savecards = [];
  final String savedCardsListKey = 'saved_cards_list';

  @override
  void initState() {
    super.initState();
    savedcards();
  }

  Future<void> savedcards() async {
    final prefs = await SharedPreferences.getInstance();
    final savedCards = prefs.getStringList(savedCardsListKey) ?? [];

    setState(() {
      savecards =
          savedCards.map((card) {
            final parts = card.split('|');
            return {
              'cardNumber': parts[0],
              'expiryDate': parts[1],
              'cardHolderName': parts[2],
              'cvvCode': parts[3],
            };
          }).toList();
    });
  }

  Future<void> deletecard(int index) async {
    final prefs = await SharedPreferences.getInstance();
    final updatedCards = List<String>.from(
      prefs.getStringList(savedCardsListKey) ?? [],
    );

    if (index < updatedCards.length) {
      updatedCards.removeAt(index);
      await prefs.setStringList(savedCardsListKey, updatedCards);
      savedcards();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('My Saved Cards')),
      body:
          savecards.isEmpty
              ? const Center(child: Text('No cards saved'))
              : ListView.builder(
                itemCount: savecards.length,
                itemBuilder: (context, index) {
                  final card = savecards[index];
                  return Card(
                    margin: const EdgeInsets.all(8),
                    child: ListTile(
                      title: Text(card['cardHolderName'] ?? 'Unknown'),
                      subtitle: Text(
                        '•••• ${card['cardNumber']?.substring(card['cardNumber']!.length - 4)}',
                      ),
                      trailing: IconButton(
                        icon: const Icon(Icons.delete, color: Colors.red),
                        onPressed: () => deletecard(index),
                      ),
                    ),
                  );
                },
              ),
      floatingActionButton: FloatingActionButton(
        onPressed: () async {
          final result = await Navigator.push(
            context,
            MaterialPageRoute(builder: (_) => const CreditCardPage()),
          );
          if (result == true) {
            savedcards();
          }
        },
        child: const Icon(Icons.add),
      ),
    );
  }
}
