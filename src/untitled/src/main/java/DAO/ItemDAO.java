package dao;

import models.Item;
import util.DBConnection;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class ItemDAO {
    public boolean add(Item item) throws SQLException {
        String sql = "INSERT INTO items (collectionId, itemName, itemCategory, marketValue, originCountry, usagePeriod, itemHistory, hasOriginalLabel) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql)) {
            ps.setInt(1, item.getCollectionId());
            ps.setString(2, item.getItemName());
            ps.setString(3, item.getItemCategory());
            ps.setBigDecimal(4, item.getMarketValue());
            ps.setString(5, item.getOriginCountry());
            ps.setString(6, item.getUsagePeriod());
            ps.setString(7, item.getItemHistory());
            ps.setBoolean(8, item.isHasOriginalLabel());
            return ps.executeUpdate() > 0;
        }
    }

    public List<Item> search(String category, String country, Double maxValue) throws SQLException {
        List<Item> items = new ArrayList<>();
        StringBuilder sql = new StringBuilder("SELECT * FROM items WHERE 1=1");
        if (category != null && !category.isEmpty()) sql.append(" AND itemCategory = ?");
        if (country != null && !country.isEmpty()) sql.append(" AND originCountry = ?");
        if (maxValue != null) sql.append(" AND marketValue <= ?");

        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql.toString())) {
            int paramIdx = 1;
            if (category != null && !category.isEmpty()) ps.setString(paramIdx++, category);
            if (country != null && !country.isEmpty()) ps.setString(paramIdx++, country);
            if (maxValue != null) ps.setDouble(paramIdx++, maxValue);

            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    items.add(Item.builder()
                            .itemId(rs.getInt("itemId"))
                            .itemName(rs.getString("itemName"))
                            .itemCategory(rs.getString("itemCategory"))
                            .marketValue(rs.getBigDecimal("marketValue"))
                            .originCountry(rs.getString("originCountry"))
                            .build());
                }
            }
        }
        return items;
    }

    public List<Item> getByCollectionId(int collectionId) throws SQLException {
        List<Item> items = new ArrayList<>();
        String sql = "SELECT * FROM items WHERE collectionId = ?";
        try (Connection conn = DBConnection.getConnection();
             PreparedStatement ps = conn.prepareStatement(sql)) {
            ps.setInt(1, collectionId);
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    items.add(Item.builder()
                            .itemId(rs.getInt("itemId"))
                            .collectionId(rs.getInt("collectionId"))
                            .itemName(rs.getString("itemName"))
                            .itemCategory(rs.getString("itemCategory"))
                            .marketValue(rs.getBigDecimal("marketValue"))
                            .originCountry(rs.getString("originCountry"))
                            .usagePeriod(rs.getString("usagePeriod"))
                            .itemHistory(rs.getString("itemHistory"))
                            .hasOriginalLabel(rs.getBoolean("hasOriginalLabel"))
                            .build());
                }
            }
        }
        return items;
    }

    public void importBatch(List<Item> items) throws SQLException {
        String sql = "INSERT INTO items (collectionId, itemName, itemCategory, marketValue, originCountry, usagePeriod, itemHistory, hasOriginalLabel) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        try (Connection conn = DBConnection.getConnection()) {
            conn.setAutoCommit(false);
            try (PreparedStatement ps = conn.prepareStatement(sql)) {
                for (Item item : items) {
                    ps.setInt(1, item.getCollectionId());
                    ps.setString(2, item.getItemName());
                    ps.setString(3, item.getItemCategory());
                    ps.setBigDecimal(4, item.getMarketValue());
                    ps.setString(5, item.getOriginCountry());
                    ps.setString(6, item.getUsagePeriod());
                    ps.setString(7, item.getItemHistory());
                    ps.setBoolean(8, item.isHasOriginalLabel());
                    ps.addBatch();
                }
                ps.executeBatch();
                conn.commit();
            } catch (SQLException e) {
                conn.rollback();
                throw e;
            }
        }
    }
}