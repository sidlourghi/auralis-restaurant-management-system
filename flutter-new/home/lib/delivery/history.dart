import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';

class DeliveryHistoryScreen extends StatefulWidget {
  const DeliveryHistoryScreen({super.key});

  @override
  State<DeliveryHistoryScreen> createState() => _DeliveryHistoryScreenState();
}

class _DeliveryHistoryScreenState extends State<DeliveryHistoryScreen> {
  List<dynamic> deliveryHistory = [];
  List<dynamic> filteredHistory = [];
  bool cherge = true;
  TextEditingController searchController = TextEditingController();

  @override
  void initState() {
    super.initState();
    deliveryhistory();
    searchController.addListener(filtration);
  }

  @override
  void dispose() {
    searchController.dispose();
    super.dispose();
  }

  void filtration() {
    final query = searchController.text.toLowerCase();
    setState(() {
      filteredHistory =
          deliveryHistory.where((delivery) {
            final name = delivery['name']?.toString().toLowerCase() ?? '';
            return name.contains(query);
          }).toList();
    });
  }

  Future<void> deliveryhistory() async {
    try {
      final response = await http.get(
        Uri.parse('http://192.168.1.5/php/history.php'),
      );

      if (response.statusCode == 200) {
        setState(() {
          deliveryHistory = jsonDecode(response.body);
          filteredHistory = deliveryHistory;
          cherge = false;
        });
      } else {
        setState(() {
          cherge = false;
        });
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Failed to load delivery history'),
            backgroundColor: Colors.red,
          ),
        );
      }
    } catch (e) {
      setState(() {
        cherge = false;
      });
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e'), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Delivery History'),
        backgroundColor: const Color.fromARGB(231, 255, 72, 0),
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(16.0),
            child: TextField(
              controller: searchController,
              decoration: InputDecoration(
                hintText: 'Search by name...',
                prefixIcon: const Icon(Icons.search),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(8),
                ),
                filled: true,
                fillColor: Colors.grey[200],
              ),
            ),
          ),
          Expanded(
            child:
                cherge
                    ? const Center(child: CircularProgressIndicator())
                    : filteredHistory.isEmpty
                    ? const Center(child: Text('No matches'))
                    : ListView.builder(
                      padding: const EdgeInsets.only(
                        left: 16,
                        right: 16,
                        bottom: 16,
                      ),
                      itemCount: filteredHistory.length,
                      itemBuilder: (context, index) {
                        final delivery = filteredHistory[index];
                        return Card(
                          margin: const EdgeInsets.only(bottom: 16),
                          child: Padding(
                            padding: const EdgeInsets.all(16),
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  delivery['name'] ?? 'No Name',
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    fontSize: 16,
                                  ),
                                ),
                                const SizedBox(height: 8),
                                Text(
                                  'Phone: ${delivery['phone'] ?? 'N/A'}',
                                  style: const TextStyle(color: Colors.grey),
                                ),
                                const SizedBox(height: 8),
                                Text(
                                  'Address: ${delivery['address'] ?? 'N/A'}',
                                ),
                                const SizedBox(height: 8),
                                Text(
                                  'Price: DA${delivery['price'] ?? '0.00'}',
                                  style: const TextStyle(
                                    fontWeight: FontWeight.bold,
                                    color: Color.fromARGB(231, 255, 72, 0),
                                  ),
                                ),
                                const SizedBox(height: 8),
                                Text(
                                  'Status: ${delivery['status'] ?? 'N/A'}',
                                  style: TextStyle(
                                    color:
                                        delivery['status'] == 'delivered'
                                            ? Colors.green
                                            : Colors.red,
                                    fontWeight: FontWeight.bold,
                                  ),
                                ),
                              ],
                            ),
                          ),
                        );
                      },
                    ),
          ),
        ],
      ),
    );
  }
}
