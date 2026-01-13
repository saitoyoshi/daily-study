#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,m,t;
  int sum = 0;
  scanf("%d %d", &n, &m);
  for (int i = 0; i < n; i++) {
	scanf("%d", &t);
	sum += t;
  }
  if (sum <= m) {
	puts("Yes");
  } else {
	puts("No");
  }
  return 0;
}
