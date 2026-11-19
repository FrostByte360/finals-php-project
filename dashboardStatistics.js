// ========================================
// DASHBOARD STATISTICS
// ========================================

async function updateDashboardStatistics() {
  try {
    const response = await fetch("fetch_dashboard_statistics.php");

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to retrieve statistics.");
    }

    const statistics = result.statistics;

    document.getElementById("totalBoarders").textContent =
      statistics.totalBoarders;

    document.getElementById("occupiedRooms").textContent =
      statistics.occupiedRooms;

    document.getElementById("availableRooms").textContent =
      statistics.availableRooms;

    document.getElementById("occupancyRate").textContent =
      statistics.occupancyRate + "%";
  } catch (error) {
    console.error("Dashboard statistics error:", error);
  }
}

// Display statistics when the page loads.
updateDashboardStatistics();
