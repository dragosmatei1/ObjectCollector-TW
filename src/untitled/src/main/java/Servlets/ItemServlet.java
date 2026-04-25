package servlets;

import dao.ItemDAO;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import models.Item;
import java.io.IOException;
import java.math.BigDecimal;
import java.sql.SQLException;
import java.util.List;

@WebServlet("/items")
public class ItemServlet extends HttpServlet {
    private final ItemDAO itemDAO = new ItemDAO();

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        String action = request.getParameter("action");

        try {
            if ("search".equals(action)) {
                handleSearch(request, response);
            } else {
                handleList(request, response);
            }
        } catch (SQLException e) {
            throw new ServletException(e);
        }
    }

    private void handleList(HttpServletRequest request, HttpServletResponse response) throws SQLException, ServletException, IOException {
        String collectionIdParam = request.getParameter("collectionId");
        if (collectionIdParam != null) {
            int collectionId = Integer.parseInt(collectionIdParam);
            List<Item> items = itemDAO.getByCollectionId(collectionId);
            request.setAttribute("items", items);
            request.setAttribute("collectionId", collectionId);
            request.getRequestDispatcher("items.jsp").forward(request, response);
        }
    }

    private void handleSearch(HttpServletRequest request, HttpServletResponse response) throws SQLException, ServletException, IOException {
        String category = request.getParameter("category");
        String country = request.getParameter("country");
        String maxValStr = request.getParameter("maxValue");
        Double maxValue = (maxValStr != null && !maxValStr.isEmpty()) ? Double.parseDouble(maxValStr) : null;

        List<Item> results = itemDAO.search(category, country, maxValue);
        request.setAttribute("items", results);
        request.getRequestDispatcher("search-results.jsp").forward(request, response);
    }

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        int collectionId = Integer.parseInt(request.getParameter("collectionId"));

        Item item = Item.builder()
                .collectionId(collectionId)
                .itemName(request.getParameter("itemName"))
                .itemCategory(request.getParameter("itemCategory"))
                .marketValue(new BigDecimal(request.getParameter("marketValue")))
                .originCountry(request.getParameter("originCountry"))
                .usagePeriod(request.getParameter("usagePeriod"))
                .itemHistory(request.getParameter("itemHistory"))
                .hasOriginalLabel(request.getParameter("hasOriginalLabel") != null)
                .build();

        try {
            itemDAO.add(item);
            response.sendRedirect("items?collectionId=" + collectionId);
        } catch (SQLException e) {
            throw new ServletException(e);
        }
    }
}