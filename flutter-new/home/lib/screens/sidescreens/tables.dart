import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'dart:math' as math;
import 'package:flutter/services.dart';

//GITHUB CODE
class TableSelectionScreen extends StatefulWidget {
  final String currentSelection;

  const TableSelectionScreen({super.key, required this.currentSelection});

  @override
  State<TableSelectionScreen> createState() => _TableSelectionScreenState();
}

class _TableSelectionScreenState extends State<TableSelectionScreen>
    with SingleTickerProviderStateMixin {
  int _selectedFloor = 0;
  int _selectedTable = 16;
  final List<String> _floors = ['Ground Floor', '1st Floor', 'Rooftop'];
  final List<List<int>> _tables = [
    [1, 2, 3, 4, 5, 6, 7, 8, 9],
    [10, 11, 12, 13, 14, 15, 16, 17],
    [18, 19, 20],
  ];

  // Table capacities
  final Map<int, int> _tableCapacities = {
    1: 4,
    2: 6,
    3: 2,
    4: 8,
    5: 4,
    6: 5,
    7: 3,
    8: 2,
    9: 2,
    10: 2,
    11: 6,
    12: 7,
    13: 2,
    14: 2,
    15: 6,
    16: 2,
    17: 5,
    18: 6,
    19: 3,
    20: 8,
  };

  Map<int, String> _tableStatus = {};
  bool _isLoading = true;
  late AnimationController _animationController;
  late Animation<double> _fadeAnimation;
  late Animation<double> _slideAnimation;
  late PageController _pageController;

  @override
  void initState() {
    super.initState();
    _fetchTableStatuses();

    _animationController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 800),
    );

    _fadeAnimation = Tween<double>(begin: 0.0, end: 1.0).animate(
      CurvedAnimation(parent: _animationController, curve: Curves.easeOut),
    );

    _slideAnimation = Tween<double>(begin: 50.0, end: 0.0).animate(
      CurvedAnimation(parent: _animationController, curve: Curves.easeOut),
    );

    _pageController = PageController(
      initialPage: _selectedFloor,
      viewportFraction: 0.85,
    );

    _animationController.forward();
    HapticFeedback.mediumImpact();
  }

  @override
  void dispose() {
    _animationController.dispose();
    _pageController.dispose();
    super.dispose();
  }

  Future<void> _fetchTableStatuses() async {
    setState(() {
      _isLoading = true;
    });

    try {
      final response = await http.get(
        Uri.parse('http://192.168.1.5/php/tables.php?action=getTables'),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success'] == true) {
          setState(() {
            _tableStatus = {
              for (var entry in data['tables'].entries)
                int.parse(entry.key): entry.value['status'],
            };
            _isLoading = false;
          });
        }
      }
    } catch (e) {
      print('Error fetching table statuses: $e');
      setState(() {
        _tableStatus = {for (var i = 1; i <= 20; i++) i: 'available'};
        _isLoading = false;
      });
    }

    _animationController.reset();
    _animationController.forward();
  }

  void _changeFloor(int index) {
    if (_selectedFloor == index) return;

    HapticFeedback.lightImpact();
    setState(() {
      _selectedFloor = index;
      _animationController.reset();
      _animationController.forward();
    });

    _pageController.animateToPage(
      index,
      duration: const Duration(milliseconds: 400),
      curve: Curves.easeInOut,
    );
  }

  void _selectTable(int tableNumber) {
    if (_selectedTable == tableNumber) return;

    HapticFeedback.selectionClick();
    setState(() {
      _selectedTable = tableNumber;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      extendBodyBehindAppBar: true,
      appBar: AppBar(
        backgroundColor: Colors.transparent,
        elevation: 0,
        leading: IconButton(
          icon: Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.9),
              shape: BoxShape.circle,
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.1),
                  blurRadius: 10,
                  spreadRadius: 1,
                ),
              ],
            ),
            child: const Icon(
              Icons.arrow_back_rounded,
              color: Color(0xFF1E2033),
            ),
          ),
          onPressed: () {
            Navigator.pop(context);
          },
        ),
        title: AnimatedOpacity(
          opacity: _fadeAnimation.value,
          duration: const Duration(milliseconds: 300),
          child: Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.9),
              borderRadius: BorderRadius.circular(30),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.05),
                  blurRadius: 15,
                  spreadRadius: 1,
                ),
              ],
            ),
            child: Text(
              'Select Your Table',
              style: GoogleFonts.montserrat(
                fontWeight: FontWeight.w600,
                fontSize: 18,
                color: const Color(0xFF1E2033),
              ),
            ),
          ),
        ),
        centerTitle: true,
        actions: [
          IconButton(
            icon: Container(
              padding: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: Colors.white.withOpacity(0.9),
                shape: BoxShape.circle,
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.1),
                    blurRadius: 10,
                    spreadRadius: 1,
                  ),
                ],
              ),
              child: const Icon(
                Icons.help_outline_rounded,
                color: Color(0xFF1E2033),
              ),
            ),
            onPressed: () {
              _showHelpDialog(context);
            },
          ),
          const SizedBox(width: 8),
        ],
      ),
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [
              const Color(0xFFF9FAFE),
              const Color(0xFFEDF0F8),
              const Color(0xFFE2E6F2),
            ],
          ),
        ),
        child: Stack(
          children: [
            // Background design elements
            Positioned(
              top: -50,
              right: -50,
              child: Container(
                width: 200,
                height: 200,
                decoration: BoxDecoration(
                  color: const Color(0xFF3F51B5).withOpacity(0.05),
                  shape: BoxShape.circle,
                ),
              ),
            ),
            Positioned(
              bottom: -100,
              left: -50,
              child: Container(
                width: 300,
                height: 300,
                decoration: BoxDecoration(
                  color: const Color(0xFFFF9800).withOpacity(0.07),
                  shape: BoxShape.circle,
                ),
              ),
            ),

            // Main content
            SafeArea(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Floor selection
                  AnimatedBuilder(
                    animation: _animationController,
                    builder: (context, child) {
                      return Transform.translate(
                        offset: Offset(0, _slideAnimation.value),
                        child: Opacity(
                          opacity: _fadeAnimation.value,
                          child: child,
                        ),
                      );
                    },
                    child: Container(
                      height: 140,
                      margin: const EdgeInsets.only(top: 16),
                      child: PageView.builder(
                        controller: _pageController,
                        onPageChanged: (index) {
                          setState(() {
                            _selectedFloor = index;
                          });
                        },
                        itemCount: _floors.length,
                        itemBuilder: (context, index) {
                          return AnimatedContainer(
                            duration: const Duration(milliseconds: 300),
                            margin: EdgeInsets.symmetric(
                              horizontal: 8,
                              vertical: _selectedFloor == index ? 0 : 10,
                            ),
                            decoration: BoxDecoration(
                              gradient: LinearGradient(
                                begin: Alignment.topLeft,
                                end: Alignment.bottomRight,
                                colors:
                                    _selectedFloor == index
                                        ? [
                                          const Color.fromARGB(
                                            255,
                                            255,
                                            153,
                                            0,
                                          ),
                                          const Color.fromARGB(255, 255, 0, 0),
                                        ]
                                        : [Colors.white, Colors.white],
                              ),
                              borderRadius: BorderRadius.circular(24),
                              boxShadow: [
                                BoxShadow(
                                  color:
                                      _selectedFloor == index
                                          ? const Color.fromARGB(
                                            255,
                                            0,
                                            0,
                                            0,
                                          ).withOpacity(0.3)
                                          : Colors.black.withOpacity(0.05),
                                  blurRadius: 15,
                                  spreadRadius: 1,
                                  offset: const Offset(0, 5),
                                ),
                              ],
                            ),
                            child: Material(
                              color: Colors.transparent,
                              child: InkWell(
                                borderRadius: BorderRadius.circular(24),
                                onTap: () => _changeFloor(index),
                                splashColor: Colors.white.withOpacity(0.1),
                                highlightColor: Colors.transparent,
                                child: Padding(
                                  padding: const EdgeInsets.all(20),
                                  child: Column(
                                    mainAxisAlignment: MainAxisAlignment.center,
                                    children: [
                                      Expanded(
                                        child: Icon(
                                          index == 0
                                              ? Icons.home_outlined
                                              : index == 1
                                              ? Icons.stairs_outlined
                                              : Icons.roofing_outlined,
                                          size: 40,
                                          color:
                                              _selectedFloor == index
                                                  ? Colors.white
                                                  : const Color.fromARGB(
                                                    255,
                                                    0,
                                                    0,
                                                    0,
                                                  ),
                                        ),
                                      ),
                                      const SizedBox(height: 12),
                                      Text(
                                        _floors[index],
                                        style: GoogleFonts.montserrat(
                                          fontSize: 16,
                                          fontWeight: FontWeight.w600,
                                          color:
                                              _selectedFloor == index
                                                  ? Colors.white
                                                  : const Color(0xFF1E2033),
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            ),
                          );
                        },
                      ),
                    ),
                  ),

                  // Floor indicators
                  Container(
                    margin: const EdgeInsets.symmetric(vertical: 16),
                    alignment: Alignment.center,
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: List.generate(_floors.length, (index) {
                        return AnimatedContainer(
                          duration: const Duration(milliseconds: 300),
                          width: _selectedFloor == index ? 20 : 8,
                          height: 8,
                          margin: const EdgeInsets.symmetric(horizontal: 4),
                          decoration: BoxDecoration(
                            color:
                                _selectedFloor == index
                                    ? const Color.fromARGB(255, 0, 0, 0)
                                    : const Color(0xFFDDDDDD),
                            borderRadius: BorderRadius.circular(12),
                          ),
                        );
                      }),
                    ),
                  ),

                  // Table status legend
                  AnimatedBuilder(
                    animation: _animationController,
                    builder: (context, child) {
                      return Transform.translate(
                        offset: Offset(0, _slideAnimation.value * 0.5),
                        child: Opacity(
                          opacity: _fadeAnimation.value,
                          child: child,
                        ),
                      );
                    },
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 24),
                      child: Row(
                        children: [
                          Text(
                            '${_tables[_selectedFloor].length} Tables',
                            style: GoogleFonts.montserrat(
                              fontSize: 18,
                              fontWeight: FontWeight.w700,
                              color: const Color(0xFF1E2033),
                            ),
                          ),
                          const Spacer(),
                          Row(
                            children: [
                              Container(
                                width: 12,
                                height: 12,
                                decoration: const BoxDecoration(
                                  color: Color(0xFF4CAF50),
                                  shape: BoxShape.circle,
                                ),
                              ),
                              const SizedBox(width: 4),
                              Text(
                                'Available',
                                style: GoogleFonts.montserrat(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.black54,
                                ),
                              ),
                              const SizedBox(width: 12),
                              Container(
                                width: 12,
                                height: 12,
                                decoration: const BoxDecoration(
                                  color: Color(0xFFFF5252),
                                  shape: BoxShape.circle,
                                ),
                              ),
                              const SizedBox(width: 4),
                              Text(
                                'Reserved',
                                style: GoogleFonts.montserrat(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w500,
                                  color: Colors.black54,
                                ),
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ),

                  // Tables grid
                  Expanded(
                    child:
                        _isLoading
                            ? const Center(child: CircularProgressIndicator())
                            : AnimatedBuilder(
                              animation: _animationController,
                              builder: (context, child) {
                                return Opacity(
                                  opacity: _fadeAnimation.value,
                                  child: child,
                                );
                              },
                              child: Padding(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 16,
                                  vertical: 8,
                                ),
                                child: GridView.builder(
                                  physics: const BouncingScrollPhysics(),
                                  gridDelegate:
                                      SliverGridDelegateWithFixedCrossAxisCount(
                                        crossAxisCount: 3,
                                        childAspectRatio: 0.85,
                                        crossAxisSpacing: 16,
                                        mainAxisSpacing: 16,
                                      ),
                                  itemCount: _tables[_selectedFloor].length,
                                  itemBuilder: (context, index) {
                                    final tableNumber =
                                        _tables[_selectedFloor][index];
                                    final isSelected =
                                        tableNumber == _selectedTable;
                                    final status =
                                        _tableStatus[tableNumber] ??
                                        'available';
                                    final capacity =
                                        _tableCapacities[tableNumber] ?? 2;
                                    final isSelectable =
                                        status != 'Reserved' &&
                                        status != 'occupied';

                                    return AnimatedBuilder(
                                      animation: _animationController,
                                      builder: (context, child) {
                                        final delay = index * 0.05;
                                        final start = 0.2 + delay;
                                        final end = 0.5 + delay;
                                        final effectiveStart = math.min(
                                          1.0,
                                          math.max(0.0, start),
                                        );
                                        final effectiveEnd = math.min(
                                          1.0,
                                          math.max(0.0, end),
                                        );

                                        final Animation<double>
                                        delayedAnimation = Tween<double>(
                                          begin: 0.0,
                                          end: 1.0,
                                        ).animate(
                                          CurvedAnimation(
                                            parent: _animationController,
                                            curve: Interval(
                                              effectiveStart,
                                              effectiveEnd,
                                              curve: Curves.easeOut,
                                            ),
                                          ),
                                        );

                                        return Transform.translate(
                                          offset: Offset(
                                            0,
                                            50 * (1 - delayedAnimation.value),
                                          ),
                                          child: Opacity(
                                            opacity: delayedAnimation.value,
                                            child: child,
                                          ),
                                        );
                                      },
                                      child: _TableCard(
                                        tableNumber: tableNumber,
                                        isSelected: isSelected,
                                        status: status,
                                        capacity: capacity,
                                        onTap:
                                            isSelectable
                                                ? () =>
                                                    _selectTable(tableNumber)
                                                : null,
                                      ),
                                    );
                                  },
                                ),
                              ),
                            ),
                  ),

                  // Table selection info and reserve button
                  if (_selectedTable > 0)
                    AnimatedBuilder(
                      animation: _animationController,
                      builder: (context, child) {
                        return Transform.translate(
                          offset: Offset(0, 30 * (1 - _fadeAnimation.value)),
                          child: Opacity(
                            opacity: _fadeAnimation.value,
                            child: child,
                          ),
                        );
                      },
                      child: Container(
                        padding: const EdgeInsets.all(20),
                        decoration: BoxDecoration(
                          color: Colors.white,
                          borderRadius: const BorderRadius.only(
                            topLeft: Radius.circular(32),
                            topRight: Radius.circular(32),
                          ),
                          boxShadow: [
                            BoxShadow(
                              color: Colors.black.withOpacity(0.05),
                              blurRadius: 20,
                              spreadRadius: 1,
                              offset: const Offset(0, -4),
                            ),
                          ],
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Row(
                              children: [
                                Container(
                                  width: 60,
                                  height: 60,
                                  decoration: BoxDecoration(
                                    color:
                                        _tableStatus[_selectedTable] ==
                                                'available'
                                            ? const Color(
                                              0xFF4CAF50,
                                            ).withOpacity(0.1)
                                            : const Color(
                                              0xFFFF5252,
                                            ).withOpacity(0.1),
                                    borderRadius: BorderRadius.circular(16),
                                    border: Border.all(
                                      color:
                                          _tableStatus[_selectedTable] ==
                                                  'available'
                                              ? const Color(0xFF4CAF50)
                                              : const Color(0xFFFF5252),
                                      width: 2,
                                    ),
                                  ),
                                  child: Center(
                                    child: Text(
                                      '$_selectedTable',
                                      style: GoogleFonts.montserrat(
                                        fontSize: 20,
                                        fontWeight: FontWeight.bold,
                                        color: const Color(0xFF1E2033),
                                      ),
                                    ),
                                  ),
                                ),
                                const SizedBox(width: 16),
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment:
                                        CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        'Table $_selectedTable',
                                        style: GoogleFonts.montserrat(
                                          fontSize: 22,
                                          fontWeight: FontWeight.w700,
                                          color: const Color(0xFF1E2033),
                                        ),
                                      ),
                                      const SizedBox(height: 4),
                                      Row(
                                        children: [
                                          Icon(
                                            Icons.people_alt_rounded,
                                            size: 18,
                                            color: Colors.black54,
                                          ),
                                          const SizedBox(width: 6),
                                          Text(
                                            '${_tableCapacities[_selectedTable] ?? 2} guests',
                                            style: GoogleFonts.montserrat(
                                              fontSize: 16,
                                              color: Colors.black54,
                                            ),
                                          ),
                                          const SizedBox(width: 16),
                                          Container(
                                            padding: const EdgeInsets.symmetric(
                                              horizontal: 12,
                                              vertical: 4,
                                            ),
                                            decoration: BoxDecoration(
                                              color:
                                                  _tableStatus[_selectedTable] ==
                                                          'available'
                                                      ? const Color(
                                                        0xFF4CAF50,
                                                      ).withOpacity(0.1)
                                                      : const Color(
                                                        0xFFFF5252,
                                                      ).withOpacity(0.1),
                                              borderRadius:
                                                  BorderRadius.circular(16),
                                            ),
                                            child: Text(
                                              _tableStatus[_selectedTable] ==
                                                      'available'
                                                  ? 'Available'
                                                  : 'Reserved',
                                              style: GoogleFonts.montserrat(
                                                fontSize: 14,
                                                fontWeight: FontWeight.w600,
                                                color:
                                                    _tableStatus[_selectedTable] ==
                                                            'available'
                                                        ? const Color(
                                                          0xFF4CAF50,
                                                        )
                                                        : const Color(
                                                          0xFFFF5252,
                                                        ),
                                              ),
                                            ),
                                          ),
                                        ],
                                      ),
                                      const SizedBox(height: 4),
                                      Text(
                                        _getTableLocation(),
                                        style: GoogleFonts.montserrat(
                                          fontSize: 14,
                                          color: Colors.black54,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                            const SizedBox(height: 24),
                            SizedBox(
                              width: double.infinity,
                              height: 56,
                              child: ElevatedButton(
                                onPressed:
                                    _tableStatus[_selectedTable] == 'available'
                                        ? () {
                                          HapticFeedback.mediumImpact();
                                          Navigator.pop(
                                            context,
                                            _selectedTable.toString(),
                                          );
                                          ScaffoldMessenger.of(
                                            context,
                                          ).showSnackBar(
                                            SnackBar(
                                              content: Text(
                                                'Table $_selectedTable reserved successfully!',
                                                style: GoogleFonts.montserrat(),
                                              ),
                                              backgroundColor: const Color(
                                                0xFF4CAF50,
                                              ),
                                              behavior:
                                                  SnackBarBehavior.floating,
                                              shape: RoundedRectangleBorder(
                                                borderRadius:
                                                    BorderRadius.circular(16),
                                              ),
                                              margin: const EdgeInsets.all(16),
                                              elevation: 8,
                                            ),
                                          );
                                        }
                                        : null,
                                style: ElevatedButton.styleFrom(
                                  backgroundColor:
                                      _tableStatus[_selectedTable] ==
                                              'available'
                                          ? const Color.fromARGB(
                                            255,
                                            255,
                                            132,
                                            24,
                                          )
                                          : Colors.grey,
                                  shape: RoundedRectangleBorder(
                                    borderRadius: BorderRadius.circular(16),
                                  ),
                                  elevation: 4,
                                ),
                                child: Text(
                                  _tableStatus[_selectedTable] == 'available'
                                      ? 'Reserve Now'
                                      : 'Table Reserved',
                                  style: GoogleFonts.montserrat(
                                    fontSize: 16,
                                    fontWeight: FontWeight.w600,
                                    color: Colors.white,
                                  ),
                                ),
                              ),
                            ),
                          ],
                        ),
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

  String _getTableLocation() {
    switch (_selectedFloor) {
      case 0:
        return 'Ground Floor • Near Window';
      case 1:
        return '1st Floor • Central Area';
      case 2:
        return 'Rooftop • Scenic View';
      default:
        return '';
    }
  }

  void _showHelpDialog(BuildContext context) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder:
          (context) => Container(
            height: MediaQuery.of(context).size.height * 0.7,
            decoration: const BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.only(
                topLeft: Radius.circular(24),
                topRight: Radius.circular(24),
              ),
            ),
            child: Column(
              children: [
                const SizedBox(height: 16),
                Container(
                  width: 40,
                  height: 5,
                  decoration: BoxDecoration(
                    color: Colors.grey.shade300,
                    borderRadius: BorderRadius.circular(20),
                  ),
                ),
                const SizedBox(height: 24),
                Text(
                  'How to Select a Table',
                  style: GoogleFonts.montserrat(
                    fontSize: 22,
                    fontWeight: FontWeight.w700,
                    color: const Color(0xFF1E2033),
                  ),
                ),
                const SizedBox(height: 32),
                Expanded(
                  child: ListView(
                    padding: const EdgeInsets.symmetric(horizontal: 24),
                    physics: const BouncingScrollPhysics(),
                    children: [
                      _buildHelpItem(
                        icon: Icons.map_outlined,
                        title: 'Choose a Floor',
                        description:
                            'Swipe left or right to select between Ground Floor, 1st Floor or Rooftop',
                      ),
                      _buildHelpItem(
                        icon: Icons.table_restaurant_outlined,
                        title: 'Browse Tables',
                        description:
                            'Green indicates available tables, red shows reserved ones. Tables display their capacity.',
                      ),
                      _buildHelpItem(
                        icon: Icons.touch_app_outlined,
                        title: 'Select a Table',
                        description:
                            'Tap on an available table to select it. View details at the bottom.',
                      ),
                      _buildHelpItem(
                        icon: Icons.check_circle_outline,
                        title: 'Confirm Reservation',
                        description:
                            'Tap "Reserve Now" to confirm your table selection.',
                      ),
                    ],
                  ),
                ),
                Padding(
                  padding: const EdgeInsets.all(24),
                  child: SizedBox(
                    width: double.infinity,
                    height: 56,
                    child: ElevatedButton(
                      onPressed: () => Navigator.of(context).pop(),
                      style: ElevatedButton.styleFrom(
                        backgroundColor: const Color.fromARGB(255, 255, 132, 0),
                        foregroundColor: Colors.white,
                        elevation: 0,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(16),
                        ),
                      ),
                      child: Text(
                        'Got it',
                        style: GoogleFonts.montserrat(
                          fontSize: 16,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ),
    );
  }

  Widget _buildHelpItem({
    required IconData icon,
    required String title,
    required String description,
  }) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 24),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: const Color.fromARGB(255, 254, 140, 1).withOpacity(0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(
              icon,
              color: const Color.fromARGB(255, 251, 123, 3),
              size: 24,
            ),
          ),
          const SizedBox(width: 16),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: GoogleFonts.montserrat(
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                    color: const Color(0xFF1E2033),
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  description,
                  style: GoogleFonts.montserrat(
                    fontSize: 14,
                    color: Colors.black54,
                    height: 1.5,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _TableCard extends StatelessWidget {
  final int tableNumber;
  final bool isSelected;
  final String status;
  final int capacity;
  final VoidCallback? onTap;

  const _TableCard({
    required this.tableNumber,
    required this.isSelected,
    required this.status,
    required this.capacity,
    this.onTap,
  });

  Color _getStatusColor() {
    switch (status) {
      case 'available':
        return const Color(0xFF4CAF50); // Green
      case 'Reserved':
      case 'occupied':
        return const Color(0xFFFF5722); // Deep Orange
      default:
        return const Color(0xFF4CAF50); // Default to green
    }
  }

  Color _getCardColor() {
    if (status == 'Reserved' || status == 'occupied') {
      return Colors.grey.shade200;
    }
    if (isSelected) {
      return const Color(0xFF80DEEA); // Light teal
    }
    return Colors.white;
  }

  @override
  Widget build(BuildContext context) {
    final bool isDisabled = status == 'Reserved' || status == 'occupied';

    return GestureDetector(
      onTap: isDisabled ? null : onTap,
      child: AnimatedContainer(
        duration: const Duration(milliseconds: 300),
        decoration: BoxDecoration(
          color: _getCardColor(),
          borderRadius: BorderRadius.circular(16),
          border: Border.all(
            color:
                isSelected && !isDisabled
                    ? const Color(0xFF26C6DA)
                    : Colors.grey.shade200,
            width: isSelected && !isDisabled ? 2 : 1,
          ),
          boxShadow:
              isSelected && !isDisabled
                  ? [
                    BoxShadow(
                      color: const Color(0xFF26C6DA).withOpacity(0.2),
                      blurRadius: 8,
                      offset: const Offset(0, 4),
                    ),
                  ]
                  : null,
        ),
        child: Stack(
          alignment: Alignment.topRight,
          children: [
            Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Text(
                  'Table $tableNumber',
                  style: GoogleFonts.poppins(
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                    color:
                        isDisabled
                            ? Colors.grey.shade500
                            : const Color(0xFF212529),
                  ),
                ),
                const SizedBox(height: 4),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(
                      Icons.person,
                      size: 16,
                      color: isDisabled ? Colors.grey.shade400 : Colors.black54,
                    ),
                    const SizedBox(width: 4),
                    Text(
                      '$capacity',
                      style: GoogleFonts.poppins(
                        fontSize: 14,
                        color:
                            isDisabled ? Colors.grey.shade400 : Colors.black54,
                      ),
                    ),
                  ],
                ),
              ],
            ),
            Container(
              width: 12,
              height: 12,
              margin: const EdgeInsets.all(8),
              decoration: BoxDecoration(
                color: _getStatusColor(),
                shape: BoxShape.circle,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
