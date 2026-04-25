package dao;

import models.Collection;
import util.DBConnection;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class CollectionDAO {
    public boolean create(Collection collection) throws SQLException {
        String sql = "INSERT INTO collections (userId, collectionName, collectionDescription, isShared) VALUES (?, ?, ?, ?)";
        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql)) {
            ps.setInt(1, collection.getUserId());
            ps.setString(2, collection.getCollectionName());
            ps.setString(3, collection.getCollectionDescription());
            ps.setBoolean(4, collection.isShared());
            return ps.executeUpdate() > 0;
        }
    }

    public List<Collection> getByUserId(int userId) throws SQLException {
        List<Collection> list = new ArrayList<>();
        String sql = "SELECT * FROM collections WHERE userId = ?";
        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql)) {
            ps.setInt(1, userId);
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    list.add(Collection.builder()
                            .collectionId(rs.getInt("collectionId"))
                            .userId(rs.getInt("userId"))
                            .collectionName(rs.getString("collectionName"))
                            .collectionDescription(rs.getString("collectionDescription"))
                            .isShared(rs.getBoolean("isShared"))
                            .build());
                }
            }
        }
        return list;
    }
}