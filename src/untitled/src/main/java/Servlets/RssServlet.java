package servlets;

import dao.StatisticsDAO;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import models.CategoryRanking;
import java.io.IOException;
import java.io.PrintWriter;
import java.sql.SQLException;
import java.util.List;

@WebServlet("/rss/popular")
public class RssServlet extends HttpServlet {
    private final StatisticsDAO statsDAO = new StatisticsDAO();

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws ServletException, IOException {
        response.setContentType("application/rss+xml;charset=UTF-8");

        try (PrintWriter out = response.getWriter()) {
            List<CategoryRanking> rankings = statsDAO.getMostPopularCategories();

            out.println("<?xml version=\"1.0\" encoding=\"UTF-8\" ?>");
            out.println("<rss version=\"2.0\">");
            out.println("<channel>");
            out.println("<title>Collector App - Top Categories</title>");
            out.println("<link>http://localhost:8080/stats</link>");
            out.println("<description>Most popular item categories in the system</description>");

            for (CategoryRanking rank : rankings) {
                out.println("<item>");
                out.println("<title>" + rank.getCategory() + "</title>");
                out.println("<description>Total items: " + rank.getCount() + "</description>");
                out.println("</item>");
            }

            out.println("</channel>");
            out.println("</rss>");
        } catch (SQLException e) {
            throw new ServletException(e);
        }
    }
}