package dao;

import models.CategoryRanking;
import util.DBConnection;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class StatisticsDAO {
    public List<CategoryRanking> getMostPopularCategories() throws SQLException {
        List<CategoryRanking> ranking = new ArrayList<>();
        String sql = "SELECT itemCategory, COUNT(*) as total FROM items GROUP BY itemCategory ORDER BY total DESC LIMIT 10";

        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql);
             ResultSet rs = ps.executeQuery()) {
            while (rs.next()) {
                ranking.add(CategoryRanking.builder()
                        .category(rs.getString("itemCategory"))
                        .count(rs.getInt("total"))
                        .build());
            }
        }
        return ranking;
    }
}